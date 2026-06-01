@props(['demande', 'disponibilites'])

<x-inventory-modal :name="'demande-review-'.$demande->id" :title="'Valider la demande #'.$demande->id" maxWidth="2xl">
        <p class="text-sm text-gray-500 mb-4">
            {{ $demande->requester->full_name }} — {{ $demande->site->site_name }}
        </p>
        <p class="text-sm text-gray-700 mb-4">{{ $demande->reason }}</p>

        <form method="POST" action="{{ route('manager.demandes.valider', $demande) }}">
            @csrf
            <table class="min-w-full text-sm mb-4">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-3 py-2 text-start">Pièce</th>
                        <th class="px-3 py-2">Demandée</th>
                        <th class="px-3 py-2">Disponible</th>
                        <th class="px-3 py-2">Approuvée</th>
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
            <p class="text-xs text-gray-500 mb-4">Mettez 0 pour refuser une ligne.</p>
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" class="btn-outline" @click="$dispatch('close-modal', 'demande-review-{{ $demande->id }}')">Annuler</button>
                <button type="submit" class="btn-brand">Enregistrer</button>
            </div>
        </form>
</x-inventory-modal>
