<?php

namespace App\Http\Controllers\Magasinier;

use App\Http\Controllers\Controller;
use App\Enums\RequestStatus;
use App\Models\Location;
use App\Models\SpareRequest;
use App\Services\RequestWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemandeController extends Controller
{
    public function __construct(
        private readonly RequestWorkflowService $workflow,
    ) {}

    public function index(): View
    {
        return view('demandes.magasinier.index', [
            'demandes' => SpareRequest::query()
                ->whereNull('dispatched_at')
                ->whereIn('status', [RequestStatus::Approved, RequestStatus::PartiallyApproved])
                ->with(['items.spare', 'requester', 'reviewer', 'site'])
                ->latest('reviewed_at')
                ->get(),
        ]);
    }

    public function show(SpareRequest $demande): View
    {
        if (! $demande->isPendingDispatch()) {
            abort(404);
        }

        $demande->load(['items.spare', 'requester', 'reviewer', 'site']);

        return view('demandes.magasinier.show', [
            'demande' => $demande,
            'locations' => Location::query()->where('is_active', true)->orderBy('location_name')->get(),
        ]);
    }

    public function sortie(Request $request, SpareRequest $demande): RedirectResponse
    {
        if (! $demande->isPendingDispatch()) {
            abort(404);
        }

        $demande->load('items');

        $request->validate([
            'location_id' => ['nullable', 'exists:locations,id'],
            'items' => ['required', 'array'],
            'items.*.quantity_dispatched' => ['required', 'integer', 'min:0'],
        ]);

        $quantities = [];
        foreach ($demande->items as $item) {
            $quantities[$item->id] = (int) ($request->input("items.{$item->id}.quantity_dispatched", 0));
        }

        $this->workflow->dispatchRequest(
            $demande,
            auth()->user(),
            $quantities,
            $request->integer('location_id') ?: null,
        );

        return redirect()
            ->route('magasinier.demandes.index')
            ->with('status', __('Sortie enregistrée.'));
    }
}
