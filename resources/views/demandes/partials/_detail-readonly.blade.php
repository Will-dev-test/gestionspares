@props(['demande', 'showTechnician' => false])

<p class="mb-4"><x-badge-statut :statut="$demande->status" /></p>

<dl class="grid grid-cols-2 gap-3 text-sm mb-6">
    @if ($showTechnician)
        <div><dt class="text-gray-500" data-i18n="roles.technician">Technicien</dt><dd>{{ $demande->requester->full_name }}</dd></div>
    @endif
    <div><dt class="text-gray-500" data-i18n="sites.title">Site</dt><dd>{{ $demande->site->site_name }}</dd></div>
    <div><dt class="text-gray-500" data-i18n="demandes.date">Date</dt><dd>{{ $demande->created_at->format('d/m/Y H:i') }}</dd></div>
    <div class="col-span-2"><dt class="text-gray-500" data-i18n="demandes.reason">Motif</dt><dd>{{ $demande->reason }}</dd></div>
    @if ($demande->notes)
        <div class="col-span-2"><dt class="text-gray-500" data-i18n="demandes.notes">Notes</dt><dd>{{ $demande->notes }}</dd></div>
    @endif
    <div><dt class="text-gray-500" data-i18n="demandes.reviewed_by">Validée par</dt><dd>{{ $demande->reviewer?->full_name ?? '—' }}</dd></div>
    <div><dt class="text-gray-500" data-i18n="demandes.validate_title">Validation</dt><dd>{{ $demande->reviewed_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
    <div><dt class="text-gray-500" data-i18n="demandes.dispatched_by">Sortie par</dt><dd>{{ $demande->dispatcher?->full_name ?? '—' }}</dd></div>
    <div><dt class="text-gray-500" data-i18n="demandes.dispatched">Sortie</dt><dd>{{ $demande->dispatched_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
</dl>

<table class="min-w-full text-sm mb-6">
    <thead class="bg-gray-50 text-gray-600">
        <tr>
            <th class="px-3 py-2 text-start" data-i18n="demandes.spare">Pièce</th>
            <th class="px-3 py-2" data-i18n="demandes.qty">Demandée</th>
            <th class="px-3 py-2" data-i18n="demandes.approved">Approuvée</th>
            <th class="px-3 py-2" data-i18n="demandes.dispatched">Sortie</th>
            <th class="px-3 py-2" data-i18n="demandes.received">Reçue</th>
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
