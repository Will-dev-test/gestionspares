<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900" data-i18n="demandes.history">Historique des demandes</h2>
    </x-slot>

    <div class="inventory-card p-4 mb-4">
        <form method="GET" action="{{ route('manager.demandes.historique') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="roles.technician">Technicien</label>
                <select name="technicien" class="rounded-xl border-gray-200 min-w-[220px]">
                    <option value="" data-i18n="demandes.all_technicians">Tous les techniciens</option>
                    @foreach ($techniciens as $technicien)
                        <option value="{{ $technicien->id }}" @selected($filtreTechnicien === $technicien->id)>
                            {{ $technicien->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-brand" data-i18n="demandes.filter">Filtrer</button>
            @if ($filtreTechnicien)
                <a href="{{ route('manager.demandes.historique') }}" class="btn-outline" data-i18n="demandes.clear_filter">Réinitialiser</a>
            @endif
        </form>
    </div>

    <div class="inventory-card overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-start">#</th>
                    <th class="px-4 py-3 text-start" data-i18n="roles.technician">Technicien</th>
                    <th class="px-4 py-3 text-start" data-i18n="sites.title">Site</th>
                    <th class="px-4 py-3 text-start" data-i18n="demandes.date">Date</th>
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
                        <td class="px-4 py-3">{{ $demande->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3"><x-badge-statut :statut="$demande->status" /></td>
                        <td class="px-4 py-3 text-end">
                            <a href="{{ route('manager.demandes.historique.show', $demande) }}"
                                class="text-brand-600 hover:underline" data-i18n="common.view">Voir</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500" data-i18n="referentials.empty">Aucun enregistrement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
