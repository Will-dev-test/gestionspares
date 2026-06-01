<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    <span data-i18n="demandes.validate_title">Valider la demande</span>
                </h2>
                <p>{{ $demande->requester->full_name }} — <span data-i18n="demandes.site">Site</span> : {{ $demande->site->site_name }}</p>
            </div>
            <a href="{{ route('manager.demandes.index') }}" class="btn-outline" data-i18n="common.back">Retour</a>
        </div>
    </x-slot>
    
    <div class="inventory-card p-6 max-w-3xl">
        <p class="text-sm text-gray-900 mb-6"><span data-i18n="demandes.reason">Motif</span> : {{ $demande->reason }}</p>

        <form method="POST" action="{{ route('manager.demandes.valider', $demande) }}">
            @csrf
            <table class="min-w-full text-sm mb-4">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-3 py-2 text-start" data-i18n="demandes.spare">Pièce</th>
                        <th class="px-3 py-2" data-i18n="demandes.qty">Demandée</th>
                        <th class="px-3 py-2" data-i18n="demandes.available">Disponible</th>
                        <th class="px-3 py-2" data-i18n="demandes.approved">Approuvée</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($demande->items as $item)
                        <tr class="border-t">
                            <td class="px-3 py-2">{{ $item->spare->spare_name }}</td>
                            <td class="px-3 py-2 text-center">{{ $item->quantity_requested }}</td>
                            <td class="px-3 py-2 text-center font-medium {{ ($disponibilites[$item->id] ?? 0) < $item->quantity_requested ? 'text-red-600' : 'text-green-600' }}">
                                {{ $disponibilites[$item->id] ?? 0 }}
                            </td>
                            <td class="px-3 py-2 text-center">
                                <input type="number" name="items[{{ $item->id }}][quantity_approved]"
                                    min="0" max="{{ $item->quantity_requested }}"
                                    value="{{ $item->quantity_requested }}"
                                    class="w-20 rounded-xl border-gray-200 mx-auto">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="text-xs text-gray-500 mb-4" data-i18n="demandes.zero_to_reject">Mettez 0 pour refuser une ligne.</p>
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="btn-brand" data-i18n="common.save">Enregistrer</button>
            </div>
        </form>
    </div>
</x-app-layout>
