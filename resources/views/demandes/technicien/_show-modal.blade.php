@props(['demande'])

<x-inventory-modal :name="'demande-show-'.$demande->id" :title="'Demande #'.$demande->id" maxWidth="2xl">
        <p class="mb-4"><x-badge-statut :statut="$demande->status" /></p>

        <dl class="grid grid-cols-2 gap-3 text-sm mb-6">
            <div><dt class="text-gray-500">Site</dt><dd>{{ $demande->site->site_name }}</dd></div>
            <div><dt class="text-gray-500">Créée le</dt><dd>{{ $demande->created_at->format('d/m/Y H:i') }}</dd></div>
            <div class="col-span-2"><dt class="text-gray-500">Motif</dt><dd>{{ $demande->reason }}</dd></div>
            @if ($demande->notes)
                <div class="col-span-2"><dt class="text-gray-500">Notes</dt><dd>{{ $demande->notes }}</dd></div>
            @endif
            <div><dt class="text-gray-500">Validation</dt><dd>{{ $demande->reviewed_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
            <div><dt class="text-gray-500">Sortie</dt><dd>{{ $demande->dispatched_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
        </dl>

        <table class="min-w-full text-sm mb-6">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-3 py-2 text-start">Pièce</th>
                    <th class="px-3 py-2">Demandée</th>
                    <th class="px-3 py-2">Approuvée</th>
                    <th class="px-3 py-2">Sortie</th>
                    <th class="px-3 py-2">Reçue</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($demande->items as $item)
                    <tr class="border-t">
                        <td class="px-3 py-2">{{ $item->spare->spare_name }}</td>
                        <td class="px-3 py-2 text-center">{{ $item->quantity_requested }}</td>
                        <td class="px-3 py-2 text-center">{{ $item->quantity_approved ?? '—' }}</td>
                        <td class="px-3 py-2 text-center">{{ $item->quantity_dispatched ?? '—' }}</td>
                        <td class="px-3 py-2 text-center">{{ $item->quantity_received ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($demande->isAwaitingReception())
            <form method="POST" action="{{ route('technicien.demandes.reception', $demande) }}" class="border-t border-gray-100 pt-4">
                @csrf
                <h4 class="font-semibold text-sm mb-3">Confirmer la réception</h4>
                @foreach ($demande->items as $item)
                    <div class="flex items-center gap-4 mb-2">
                        <span class="flex-1 text-sm">{{ $item->spare->spare_name }} (max {{ $item->quantity_dispatched }})</span>
                        <input type="number" name="items[{{ $item->id }}][quantity_received]" min="0"
                            max="{{ $item->quantity_dispatched }}" value="{{ $item->quantity_dispatched }}"
                            class="w-24 rounded-xl border-gray-200" required>
                    </div>
                @endforeach
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" class="btn-outline" @click="$dispatch('close-modal', 'demande-show-{{ $demande->id }}')">Fermer</button>
                    <button type="submit" class="btn-brand">Confirmer</button>
                </div>
            </form>
        @else
            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="button" class="btn-outline" @click="$dispatch('close-modal', 'demande-show-{{ $demande->id }}')">Fermer</button>
            </div>
        @endif
</x-inventory-modal>
