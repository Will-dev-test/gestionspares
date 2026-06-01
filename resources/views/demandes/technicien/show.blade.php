<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <h2 class="text-2xl font-bold text-gray-900">

                <span data-i18n="demandes.detail_title">Détail de la demande</span> #{{ $demande->id }}

            </h2>

            <a href="{{ route('technicien.demandes.index') }}" class="btn-outline" data-i18n="common.back">Retour</a>

        </div>

    </x-slot>



    <div class="inventory-card p-6 max-w-3xl">

        @include('demandes.partials._detail-readonly', ['demande' => $demande])



        @if ($demande->isAwaitingReception())

            <form method="POST" action="{{ route('technicien.demandes.reception', $demande) }}" class="border-t border-gray-100 pt-4">

                @csrf

                <h4 class="font-semibold text-sm mb-3" data-i18n="demandes.confirm_reception">Confirmer la réception</h4>

                @foreach ($demande->items as $item)

                    <div class="flex items-center gap-4 mb-2">

                        <span class="flex-1 text-sm">{{ $item->spare->spare_name }} (max {{ $item->quantity_dispatched }})</span>

                        <input type="number" name="items[{{ $item->id }}][quantity_received]" min="0"

                            max="{{ $item->quantity_dispatched }}" value="{{ $item->quantity_dispatched }}"

                            class="w-24 rounded-xl border-gray-200" required>

                    </div>

                @endforeach

                <div class="flex justify-end gap-3 mt-4">

                    <button type="submit" class="btn-brand" data-i18n="common.save">Enregistrer</button>

                </div>

            </form>

        @endif

    </div>

</x-app-layout>

