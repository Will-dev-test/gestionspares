<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="text-2xl font-bold text-gray-900">
                <span data-i18n="demandes.dispatch_title">Sortie de stock</span> #{{ $demande->id }}
            </h2>
            <a href="{{ route('magasinier.demandes.index') }}" class="btn-outline" data-i18n="common.back">Retour</a>
        </div>
    </x-slot>

    <div class="inventory-card p-6 max-w-3xl">
        <p class="text-sm text-gray-500 mb-4">
            {{ $demande->site->site_name }} — {{ $demande->requester->full_name }}
        </p>

        <form method="POST" action="{{ route('magasinier.demandes.sortie', $demande) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="emplacements.title">Emplacement (optionnel)</label>
                <select name="location_id" class="w-full rounded-xl border-gray-200 max-w-md">
                    <option value="" data-i18n="demandes.all_locations">— Tous emplacements —</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}">{{ $location->location_name }}</option>
                    @endforeach
                </select>
            </div>

            <table class="min-w-full text-sm mb-4">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-3 py-2 text-start" data-i18n="demandes.spare">Pièce</th>
                        <th class="px-3 py-2" data-i18n="demandes.approved">Approuvée</th>
                        <th class="px-3 py-2" data-i18n="demandes.dispatched">Sortie</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($demande->items as $item)
                        @if (($item->quantity_approved ?? 0) > 0)
                            <tr class="border-t">
                                <td class="px-3 py-2">{{ $item->spare->spare_name }}</td>
                                <td class="px-3 py-2 text-center">{{ $item->quantity_approved }}</td>
                                <td class="px-3 py-2 text-center">
                                    <input type="number" name="items[{{ $item->id }}][quantity_dispatched]"
                                        min="0" max="{{ $item->quantity_approved }}"
                                        value="{{ $item->quantity_approved }}"
                                        class="w-20 rounded-xl border-gray-200">
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="btn-brand" data-i18n="demandes.save_dispatch">Enregistrer la sortie</button>
            </div>
        </form>
    </div>
</x-app-layout>
