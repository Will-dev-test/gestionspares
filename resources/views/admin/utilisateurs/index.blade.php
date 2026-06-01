<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="text-2xl font-bold text-gray-900" data-i18n="users.title">Utilisateurs</h2>
            <a href="{{ route('admin.utilisateurs.create') }}" class="btn-brand" data-i18n="users.add">Ajouter</a>
        </div>
    </x-slot>

    @include('admin._alerts')

    <div class="inventory-card overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 sticky top-0">
                <tr>
                    <th class="px-4 py-3 text-start" data-i18n="auth.last_name">Nom</th>
                    <th class="px-4 py-3 text-start" data-i18n="auth.first_name">Prénom</th>
                    <th class="px-4 py-3 text-start" data-i18n="auth.email">E-mail</th>
                    <th class="px-4 py-3 text-start" data-i18n="users.role">Rôle</th>
                    <th class="px-4 py-3 text-start" data-i18n="users.status">État</th>
                    <th class="px-4 py-3 text-start" data-i18n="users.last_seen">Dernière activité</th>
                    <th class="px-4 py-3 text-end" data-i18n="users.actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($utilisateurs as $utilisateur)
                    @php $online = $utilisateur->isOnlineAmong($onlineUserIds); @endphp
                    <tr class="border-t border-gray-100 hover:bg-gray-50/80">
                        <td class="px-4 py-3 font-medium">{{ $utilisateur->lastname }}</td>
                        <td class="px-4 py-3">{{ $utilisateur->firstname }}</td>
                        <td class="px-4 py-3">{{ $utilisateur->email }}</td>
                        <td class="px-4 py-3"><span data-i18n="{{ $utilisateur->role->translationKey() }}"></span></td>
                        <td class="px-4 py-3">
                            @include('admin.partials.active-badge', ['active' => $utilisateur->is_active])
                        </td>
                        <td class="px-4 py-3">
                            @if ($online)
                                <span class="inline-flex items-center gap-1.5 text-green-700 font-medium">
                                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                    <span data-i18n="users.online">En ligne</span>
                                </span>
                            @elseif ($utilisateur->last_seen_at)
                                {{ $utilisateur->last_seen_at->format('d/m/Y H:i') }}
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-end space-x-2">
                            <a href="{{ route('admin.utilisateurs.edit', $utilisateur) }}"
                                class="text-sm text-orange-600 hover:text-orange-700" data-i18n="users.edit">Modifier</a>
                            @if ($utilisateur->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.utilisateurs.destroy', $utilisateur) }}" class="inline"
                                    onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-700" data-i18n="users.delete">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-gray-500" data-i18n="referentials.empty">Aucun enregistrement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
