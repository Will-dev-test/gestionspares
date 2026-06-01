<?php

namespace App\Http\Controllers\Magasinier;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEntreeRequest;
use App\Models\Location;
use App\Models\Source;
use App\Models\Spare;
use App\Models\Supply;
use App\Services\SupplyEntryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EntreeController extends Controller
{
    public function __construct(
        private readonly SupplyEntryService $supplyEntry,
    ) {}

    public function index(): View
    {
        return view('magasinier.entrees.index', [
            'entrees' => Supply::query()
                ->with(['spare', 'location', 'source', 'creator'])
                ->latest('supplied_at')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('magasinier.entrees.create', [
            'spares' => Spare::query()->where('is_active', true)->orderBy('spare_name')->get(),
            'locations' => Location::query()->where('is_active', true)->orderBy('location_name')->get(),
            'sources' => Source::query()->where('is_active', true)->orderBy('source_name')->get(),
        ]);
    }

    public function store(StoreEntreeRequest $request): RedirectResponse
    {
        $this->supplyEntry->record($request->user(), $request->validated());

        return redirect()
            ->route('magasinier.entrees.index')
            ->with('status', __('Entrée enregistrée.'));
    }
}
