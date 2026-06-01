<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="text-2xl font-bold text-gray-900" data-i18n="entrees.title">Entrées en stock</h2>
            <a href="{{ route('magasinier.entrees.create') }}" class="btn-brand" data-i18n="entrees.add">Nouvelle entrée</a>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-4 p-4 bg-green-50 text-green-800 rounded-xl text-sm border border-green-100">
            {{ session('status') }}
        </div>
    @endif

    <div class="inventory-card overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-start" data-i18n="demandes.date">Date</th>
                    <th class="px-4 py-3 text-start" data-i18n="demandes.spare">Pièce</th>
                    <th class="px-4 py-3 text-start" data-i18n="emplacements.title">Emplacement</th>
                    <th class="px-4 py-3 text-start" data-i18n="sources.title">Source</th>
                    <th class="px-4 py-3 text-start" data-i18n="entrees.detail">Détail</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($entrees as $entree)
                    <tr class="border-t border-gray-100 hover:bg-gray-50/80">
                        <td class="px-4 py-3">{{ $entree->supplied_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 font-medium">{{ $entree->spare->spare_name }}</td>
                        <td class="px-4 py-3">{{ $entree->location->location_name }}</td>
                        <td class="px-4 py-3">{{ $entree->source->source_name }}</td>
                        <td class="px-4 py-3 text-gray-600">
                            @if ($entree->serial_number)
                                {{ $entree->serial_number }}
                                @if ($entree->condition)
                                    (<span data-i18n="{{ $entree->condition->translationKey() }}"></span>)
                                @endif
                            @else
                                +{{ $entree->quantity_new ?? 0 }} <span data-i18n="entrees.qty_new_short">neuf</span> /
                                +{{ $entree->quantity_repaired ?? 0 }} <span data-i18n="entrees.qty_repaired_short">réparé</span> /
                                +{{ $entree->quantity_reused ?? 0 }} <span data-i18n="entrees.qty_reused_short">réutilisé</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-gray-500" data-i18n="referentials.empty">Aucun enregistrement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
