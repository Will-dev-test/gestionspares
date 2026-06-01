<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSiteRequest;
use App\Http\Requests\UpdateSiteRequest;
use App\Models\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function index(): View
    {
        return view('admin.sites.index', [
            'sites' => Site::query()->orderBy('site_name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.sites.create', ['site' => new Site()]);
    }

    public function store(StoreSiteRequest $request): RedirectResponse
    {
        Site::create($request->validated());

        return redirect()->route('admin.sites.index')->with('status', 'saved');
    }

    public function edit(Site $site): View
    {
        return view('admin.sites.edit', compact('site'));
    }

    public function update(UpdateSiteRequest $request, Site $site): RedirectResponse
    {
        $site->update($request->validated());

        return redirect()->route('admin.sites.index')->with('status', 'saved');
    }

    public function destroy(Site $site): RedirectResponse
    {
        if ($site->requests()->exists()) {
            return back()->withErrors([
                'suppression' => 'Impossible de supprimer : des demandes sont liées à ce site.',
            ]);
        }

        $site->delete();

        return redirect()->route('admin.sites.index')->with('status', 'saved');
    }
}
