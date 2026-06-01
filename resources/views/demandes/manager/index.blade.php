<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900" data-i18n="demandes.to_validate">Demandes à valider</h2>
    </x-slot>

    <div class="inventory-card overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-start">#</th>
                    <th class="px-4 py-3 text-start" data-i18n="roles.technician">Technicien</th>
                    <th class="px-4 py-3 text-start" data-i18n="sites.title">Site</th>
                    <th class="px-4 py-3 text-start" data-i18n="demandes.date">Date</th>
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
                        <td class="px-4 py-3 text-end">
                            <a href="{{ route('manager.demandes.show', $demande) }}"
                                class="text-brand-600 hover:underline" data-i18n="demandes.validate_title">Valider</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500" data-i18n="referentials.empty">Aucun enregistrement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
