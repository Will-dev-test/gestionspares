<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900" data-i18n="dashboard.title">Tableau de bord</h2>
        <p class="text-sm text-gray-500 mt-1" data-i18n="dashboard.subtitle">Vue d'ensemble du magasin</p>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <x-stat-card variant="orange" label="Demandes en attente" :value="$stats['en_attente']" i18n-label="demandes.pending_count" />
        <x-stat-card variant="green" label="À sortir" :value="$stats['a_sortir']" i18n-label="demandes.to_ship" />
    </div>

    <div class="inventory-card p-6">
        <p class="text-gray-600" data-i18n="dashboard.welcome">Bienvenue,</p>
        <p class="text-lg font-semibold text-gray-900 mt-1">{{ $user->full_name }}</p>
        <p class="text-sm text-gray-500 mt-2">
            <span data-i18n="dashboard.role">Rôle</span> :
            <strong data-i18n="{{ $user->role->translationKey() }}"></strong>
        </p>

        <div class="mt-6 flex flex-wrap gap-3">
            @if ($user->hasAnyRole(\App\Enums\UserRole::Technician))
                <a href="{{ route('technicien.demandes.index') }}" class="btn-brand" data-i18n="demandes.my_requests">Mes demandes</a>
            @endif
            @if ($user->hasAnyRole(\App\Enums\UserRole::Manager))
                <a href="{{ route('manager.demandes.index') }}" class="btn-outline" data-i18n="demandes.to_validate">Demandes à valider</a>
                <a href="{{ route('manager.demandes.historique') }}" class="btn-outline" data-i18n="demandes.history">Historique</a>
            @endif
            @if ($user->hasAnyRole(\App\Enums\UserRole::Storekeeper))
                <a href="{{ route('magasinier.demandes.index') }}" class="btn-outline" data-i18n="demandes.to_ship">Sorties à faire</a>
            @endif
        </div>
    </div>
</x-app-layout>
