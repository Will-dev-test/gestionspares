<?php

namespace App\Services;

use App\Enums\RequestStatus;
use App\Enums\UserRole;
use App\Models\RequestItem;
use App\Models\Site;
use App\Models\SpareRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RequestWorkflowService
{
    public function __construct(
        private readonly StockDispatchService $stockDispatch,
    ) {}

    /** @param  array{site_id: int, reason: string, notes?: string|null, items: array<int, array{spare_id: int, quantity_requested: int}>}  $data */
    public function createRequest(User $technician, array $data): SpareRequest
    {
        return DB::transaction(function () use ($technician, $data) {
            $request = SpareRequest::create([
                'requested_by' => $technician->id,
                'site_id' => $data['site_id'],
                'reason' => $data['reason'],
                'notes' => $data['notes'] ?? null,
                'status' => RequestStatus::Pending,
            ]);

            foreach ($data['items'] as $item) {
                RequestItem::create([
                    'request_id' => $request->id,
                    'spare_id' => $item['spare_id'],
                    'quantity_requested' => $item['quantity_requested'],
                ]);
            }

            return $request->load('items.spare', 'site', 'requester');
        });
    }

    /** @param  array<int, int>  $approvedQuantities  [item_id => quantity] */
    public function reviewRequest(SpareRequest $request, User $manager, array $approvedQuantities): SpareRequest
    {
        $this->assertStatus($request, RequestStatus::Pending);

        return DB::transaction(function () use ($request, $manager, $approvedQuantities) {
            $totalApproved = 0;
            $totalRequested = 0;
            $partial = false;

            foreach ($request->items as $item) {
                $requested = $item->quantity_requested;
                $approved = min(
                    $requested,
                    max(0, (int) ($approvedQuantities[$item->id] ?? 0))
                );

                $item->update(['quantity_approved' => $approved]);
                $totalApproved += $approved;
                $totalRequested += $requested;

                if ($approved > 0 && $approved < $requested) {
                    $partial = true;
                }
            }

            if ($totalApproved === 0) {
                $status = RequestStatus::Rejected;
            } elseif ($partial || $totalApproved < $totalRequested) {
                $status = RequestStatus::PartiallyApproved;
            } else {
                $status = RequestStatus::Approved;
            }

            $request->update([
                'reviewed_by' => $manager->id,
                'reviewed_at' => now(),
                'status' => $status,
            ]);

            return $request->fresh(['items.spare', 'requester', 'reviewer', 'site']);
        });
    }

    /** @param  array<int, int>  $dispatchedQuantities  [item_id => quantity] */
    public function dispatchRequest(
        SpareRequest $request,
        User $storekeeper,
        array $dispatchedQuantities,
        ?int $locationId = null,
    ): SpareRequest {
        if (! $request->isPendingDispatch()) {
            throw ValidationException::withMessages([
                'request' => 'Cette demande n\'est pas prête pour une sortie.',
            ]);
        }

        return DB::transaction(function () use ($request, $storekeeper, $dispatchedQuantities, $locationId) {
            foreach ($request->items as $item) {
                $quantity = min(
                    (int) ($item->quantity_approved ?? 0),
                    max(0, (int) ($dispatchedQuantities[$item->id] ?? 0))
                );

                $item->update(['quantity_dispatched' => $quantity]);

                if ($quantity > 0) {
                    $this->stockDispatch->dispatchForItem($item, $quantity, $locationId);
                }
            }

            $request->update([
                'dispatched_by' => $storekeeper->id,
                'dispatched_at' => now(),
            ]);

            return $request->fresh(['items.spare', 'requester', 'reviewer', 'dispatcher', 'site']);
        });
    }

    /** @param  array<int, int>  $receivedQuantities  [item_id => quantity] */
    public function confirmReception(SpareRequest $request, User $technician, array $receivedQuantities): SpareRequest
    {
        if (! $request->isAwaitingReception()) {
            throw ValidationException::withMessages([
                'request' => 'Cette demande n\'est pas en attente de réception.',
            ]);
        }

        if ($request->requested_by !== $technician->id && ! $technician->hasRole(UserRole::Admin)) {
            throw ValidationException::withMessages([
                'request' => 'Seul le technicien demandeur peut confirmer la réception.',
            ]);
        }

        return DB::transaction(function () use ($request, $receivedQuantities) {
            foreach ($request->items as $item) {
                $max = (int) ($item->quantity_dispatched ?? 0);
                $received = min($max, max(0, (int) ($receivedQuantities[$item->id] ?? 0)));

                $item->update([
                    'quantity_received' => $received,
                    'received_at' => $received > 0 ? now() : null,
                ]);
            }

            return $request->fresh(['items.spare', 'requester', 'reviewer', 'site']);
        });
    }

    private function assertStatus(SpareRequest $request, RequestStatus $expected): void
    {
        if ($request->status !== $expected) {
            throw ValidationException::withMessages([
                'request' => 'Le statut actuel de la demande ne permet pas cette action.',
            ]);
        }
    }
}
