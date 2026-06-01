<?php

namespace App\Http\Controllers\Manager;

use App\Enums\RequestStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\SpareRequest;
use App\Models\User;
use App\Services\RequestWorkflowService;
use App\Services\StockDispatchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemandeController extends Controller
{
    public function __construct(
        private readonly RequestWorkflowService $workflow,
        private readonly StockDispatchService $stockDispatch,
    ) {}

    public function index(): View
    {
        return view('demandes.manager.index', [
            'demandes' => SpareRequest::query()
                ->where('status', RequestStatus::Pending)
                ->with(['items.spare', 'requester', 'site'])
                ->latest()
                ->get(),
        ]);
    }

    public function historique(Request $request): View
    {
        $filtreTechnicien = $request->integer('technicien') ?: null;

        $demandes = SpareRequest::query()
            ->with(['items.spare', 'requester', 'site', 'reviewer', 'dispatcher'])
            ->when($filtreTechnicien, fn ($q) => $q->where('requested_by', $filtreTechnicien))
            ->latest()
            ->get();

        return view('demandes.manager.historique', [
            'demandes' => $demandes,
            'techniciens' => User::query()
                ->where('role', UserRole::Technician->value)
                ->where('is_active', true)
                ->orderBy('lastname')
                ->orderBy('firstname')
                ->get(),
            'filtreTechnicien' => $filtreTechnicien,
        ]);
    }

    public function historiqueShow(SpareRequest $demande): View
    {
        $demande->load(['items.spare', 'requester', 'reviewer', 'dispatcher', 'site']);

        return view('demandes.manager.historique-show', compact('demande'));
    }

    public function show(SpareRequest $demande): View|RedirectResponse
    {
        if ($demande->status !== RequestStatus::Pending) {
            return redirect()->route('manager.demandes.historique.show', $demande);
        }

        $demande->load(['items.spare', 'requester', 'site']);

        $disponibilites = [];
        foreach ($demande->items as $item) {
            $disponibilites[$item->id] = $this->stockDispatch->availableQuantity($item->spare_id);
        }

        return view('demandes.manager.show', compact('demande', 'disponibilites'));
    }

    public function valider(Request $request, SpareRequest $demande): RedirectResponse
    {
        if ($demande->status !== RequestStatus::Pending) {
            abort(404);
        }

        $demande->load('items');

        $request->validate([
            'items' => ['required', 'array'],
            'items.*.quantity_approved' => ['required', 'integer', 'min:0'],
        ]);

        $quantities = [];
        foreach ($demande->items as $item) {
            $quantities[$item->id] = (int) ($request->input("items.{$item->id}.quantity_approved", 0));
        }

        $this->workflow->reviewRequest($demande, auth()->user(), $quantities);

        return redirect()
            ->route('manager.demandes.index')
            ->with('status', __('Demande traitée.'));
    }
}
