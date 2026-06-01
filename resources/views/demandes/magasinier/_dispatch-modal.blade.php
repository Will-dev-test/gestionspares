@props(['demande', 'locations'])

<x-inventory-modal :name="'demande-dispatch-'.$demande->id" :title="'Sortie — demande #'.$demande->id" maxWidth="2xl">
        <p class="text-sm text-gray-500 mb-4">
            {{ $demande->site->site_name }} — {{ $demande->requester->full_name }}
        </p>

        <form method="POST" action="{{ route('magasinier.demandes.sortie', $demande) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Emplacement (optionnel)</label>
                <select name="location_id" class="w-full rounded-xl border-gray-200 max-w-md">
                    <option value="">— Tous emplacements —</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}">{{ $location->location_name }}</option>
                    @endforeach
                </select>
            </div>

            <table class="min-w-full text-sm mb-4">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-3 py-2 text-start">Pièce</th>
                        <th class="px-3 py-2">Approuvée</th>
                        <th class="px-3 py-2">Sortie</th>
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
                <button type="button" class="btn-outline" @click="$dispatch('close-modal', 'demande-dispatch-{{ $demande->id }}')">Annuler</button>
                <button type="submit" class="btn-brand">Enregistrer la sortie</button>
            </div>
        </form>
</x-inventory-modal>
