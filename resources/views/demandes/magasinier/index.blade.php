<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900" data-i18n="demandes.to_ship">Sorties à effectuer</h2>
    </x-slot>

    <div class="inventory-card overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-start">#</th>
                    <th class="px-4 py-3 text-start" data-i18n="roles.technician">Technicien</th>
                    <th class="px-4 py-3 text-start" data-i18n="sites.title">Site</th>
                    <th class="px-4 py-3 text-start" data-i18n="demandes.status">Statut</th>
                    <th class="px-4 py-3 text-end" data-i18n="users.actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($demandes as $demande)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $demande->id }}</td>
                        <td class="px-4 py-3">{{ $demande->requester->full_name }}</td>
                        <td class="px-4 py-3">{{ $demande->site->site_name }}</td>
                        <td class="px-4 py-3"><x-badge-statut :statut="$demande->status" /></td>
                        <td class="px-4 py-3 text-end">
                            <a href="{{ route('magasinier.demandes.show', $demande) }}"
                                class="text-brand-600 hover:underline" data-i18n="demandes.dispatch_title">Sortie</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500" data-i18n="referentials.empty">Aucun enregistrement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
