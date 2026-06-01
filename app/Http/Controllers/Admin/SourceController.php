<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSourceRequest;
use App\Http\Requests\UpdateSourceRequest;
use App\Models\Source;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SourceController extends Controller
{
    public function index(): View
    {
        return view('admin.sources.index', [
            'sources' => Source::query()->orderBy('source_name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.sources.create', ['source' => new Source()]);
    }

    public function store(StoreSourceRequest $request): RedirectResponse
    {
        Source::create($request->validated());

        return redirect()->route('admin.sources.index')->with('status', 'saved');
    }

    public function edit(Source $source): View
    {
        return view('admin.sources.edit', compact('source'));
    }

    public function update(UpdateSourceRequest $request, Source $source): RedirectResponse
    {
        $source->update($request->validated());

        return redirect()->route('admin.sources.index')->with('status', 'saved');
    }

    public function destroy(Source $source): RedirectResponse
    {
        if ($source->supplies()->exists()) {
            return back()->withErrors([
                'suppression' => 'Impossible de supprimer : des approvisionnements sont liés à cette source.',
            ]);
        }

        $source->delete();

        return redirect()->route('admin.sources.index')->with('status', 'saved');
    }
}
