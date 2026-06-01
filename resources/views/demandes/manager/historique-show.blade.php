<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="text-2xl font-bold text-gray-900">
                <span data-i18n="demandes.detail_title">Détail de la demande</span> #{{ $demande->id }}
            </h2>
            <a href="{{ route('manager.demandes.historique', ['technicien' => $demande->requested_by]) }}" class="btn-outline" data-i18n="common.back">Retour</a>
        </div>
    </x-slot>

    <div class="inventory-card p-6 max-w-3xl">
        @include('demandes.partials._detail-readonly', ['demande' => $demande, 'showTechnician' => true])
    </div>
</x-app-layout>
