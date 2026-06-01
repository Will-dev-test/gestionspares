<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUtilisateurRequest;
use App\Http\Requests\UpdateUtilisateurRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UtilisateurController extends Controller
{
    public function index(): View
    {
        $onlineUserIds = DB::table('sessions')
            ->whereNotNull('user_id')
            ->where('last_activity', '>=', now()->subMinutes(User::ONLINE_MINUTES)->timestamp)
            ->distinct()
            ->pluck('user_id')
            ->map(fn ($id) => (int) $id);

        return view('admin.utilisateurs.index', [
            'utilisateurs' => User::query()
                ->orderBy('lastname')
                ->orderBy('firstname')
                ->get(),
            'onlineUserIds' => $onlineUserIds,
        ]);
    }

    public function create(): View
    {
        return view('admin.utilisateurs.create', [
            'utilisateur' => new User(),
            'roles' => UserRole::cases(),
        ]);
    }

    public function store(StoreUtilisateurRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (empty($data['password'])) {
            $data['password'] = 'password';
        }

        User::create($data);

        return redirect()
            ->route('admin.utilisateurs.index')
            ->with('status', 'utilisateur-cree');
    }

    public function edit(User $utilisateur): View
    {
        return view('admin.utilisateurs.edit', [
            'utilisateur' => $utilisateur,
            'roles' => UserRole::cases(),
        ]);
    }

    public function update(UpdateUtilisateurRequest $request, User $utilisateur): RedirectResponse
    {
        $donnees = $request->safe()->except(['password']);

        if ($request->filled('password')) {
            $donnees['password'] = $request->password;
        }

        $utilisateur->update($donnees);

        return redirect()
            ->route('admin.utilisateurs.index')
            ->with('status', 'utilisateur-modifie');
    }

    public function destroy(User $utilisateur): RedirectResponse
    {
        if ($utilisateur->id === auth()->id()) {
            return back()->withErrors([
                'suppression' => 'Vous ne pouvez pas supprimer votre propre compte.',
            ]);
        }

        $utilisateur->delete();

        return redirect()
            ->route('admin.utilisateurs.index')
            ->with('status', 'utilisateur-supprime');
    }
}
