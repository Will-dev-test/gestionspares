<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SpareUnit;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMaterielRequest;
use App\Http\Requests\UpdateMaterielRequest;
use App\Models\Category;
use App\Models\Spare;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MaterielController extends Controller
{
    public function index(): View
    {
        return view('admin.materiels.index', [
            'materiels' => Spare::query()->with('category')->orderBy('spare_name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.materiels.create', [
            'materiel' => new Spare(),
            'categories' => Category::query()->where('is_active', true)->orderBy('category_name')->get(),
            'units' => SpareUnit::cases(),
        ]);
    }

    public function store(StoreMaterielRequest $request): RedirectResponse
    {
        Spare::create($request->validated());

        return redirect()->route('admin.materiels.index')->with('status', 'saved');
    }

    public function edit(Spare $materiel): View
    {
        return view('admin.materiels.edit', [
            'materiel' => $materiel,
            'categories' => Category::query()->where('is_active', true)->orderBy('category_name')->get(),
            'units' => SpareUnit::cases(),
        ]);
    }

    public function update(UpdateMaterielRequest $request, Spare $materiel): RedirectResponse
    {
        $materiel->update($request->validated());

        return redirect()->route('admin.materiels.index')->with('status', 'saved');
    }

    public function destroy(Spare $materiel): RedirectResponse
    {
        if ($materiel->stockLines()->exists() || $materiel->requestItems()->exists()) {
            return back()->withErrors([
                'suppression' => 'Impossible de supprimer : cette pièce est utilisée en stock ou dans des demandes.',
            ]);
        }

        $materiel->delete();

        return redirect()->route('admin.materiels.index')->with('status', 'saved');
    }
}
