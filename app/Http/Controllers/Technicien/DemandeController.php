<?php

namespace App\Http\Controllers\Technicien;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTechnicienDemandeRequest;
use App\Models\Site;
use App\Models\Spare;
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
        return view('demandes.technicien.index', [
            'demandes' => SpareRequest::query()
                ->where('requested_by', auth()->id())
                ->with(['items.spare', 'site'])
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        $initialItems = collect(old('items', [['spare_id' => '', 'quantity_requested' => '']]))
            ->map(fn ($item) => [
                'spare_id' => (string) ($item['spare_id'] ?? ''),
                'quantity_requested' => (string) ($item['quantity_requested'] ?? ''),
            ])->values()->all();

        if ($initialItems === []) {
            $initialItems = [['spare_id' => '', 'quantity_requested' => '']];
        }

        return view('demandes.technicien.create', [
            'spares' => Spare::query()->where('is_active', true)->orderBy('spare_name')->get(),
            'sites' => Site::query()->where('is_active', true)->orderBy('site_name')->get(),
            'initialItems' => $initialItems,
        ]);
    }

    public function store(StoreTechnicienDemandeRequest $request): RedirectResponse
    {
        $demande = $this->workflow->createRequest(auth()->user(), $request->validated());

        return redirect()
            ->route('technicien.demandes.show', $demande)
            ->with('status', __('Demande enregistrée.'));
    }

    public function show(SpareRequest $demande): View
    {
        $this->authorizeTechnician($demande);
        $demande->load(['items.spare', 'requester', 'reviewer', 'dispatcher', 'site']);

        return view('demandes.technicien.show', compact('demande'));
    }

    public function confirmerReception(Request $request, SpareRequest $demande): RedirectResponse
    {
        $this->authorizeTechnician($demande);
        $demande->load('items');

        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.quantity_received' => ['required', 'integer', 'min:0'],
        ]);

        $quantities = [];
        foreach ($demande->items as $item) {
            $quantities[$item->id] = (int) ($data['items'][$item->id]['quantity_received'] ?? 0);
        }

        $this->workflow->confirmReception($demande, auth()->user(), $quantities);

        return redirect()
            ->route('technicien.demandes.show', $demande)
            ->with('status', __('Réception confirmée.'));
    }

    private function authorizeTechnician(SpareRequest $demande): void
    {
        if ($demande->requested_by !== auth()->id() && ! auth()->user()->hasRole(UserRole::Admin)) {
            abort(403);
        }
    }
}
