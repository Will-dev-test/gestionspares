<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmplacementRequest;
use App\Http\Requests\UpdateEmplacementRequest;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmplacementController extends Controller
{
    public function index(): View
    {
        return view('admin.emplacements.index', [
            'emplacements' => Location::query()->orderBy('location_name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.emplacements.create', [
            'emplacement' => new Location(),
        ]);
    }

    public function store(StoreEmplacementRequest $request): RedirectResponse
    {
        Location::create($request->validated());

        return redirect()->route('admin.emplacements.index')->with('status', 'saved');
    }

    public function edit(Location $emplacement): View
    {
        return view('admin.emplacements.edit', compact('emplacement'));
    }

    public function update(UpdateEmplacementRequest $request, Location $emplacement): RedirectResponse
    {
        $emplacement->update($request->validated());

        return redirect()->route('admin.emplacements.index')->with('status', 'saved');
    }

    public function destroy(Location $emplacement): RedirectResponse
    {
        if ($emplacement->stockLines()->exists()) {
            return back()->withErrors([
                'suppression' => 'Impossible de supprimer : des stocks sont liés à cet emplacement.',
            ]);
        }

        $emplacement->delete();

        return redirect()->route('admin.emplacements.index')->with('status', 'saved');
    }
}
