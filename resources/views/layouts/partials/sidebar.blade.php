@php
    use App\Enums\UserRole;
    $user = auth()->user();
    $isAdmin = $user->role === UserRole::Admin;
@endphp

<aside class="inventory-sidebar">
    <div class="px-6 py-5 border-b border-gray-100">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <div class="w-9 h-9 rounded-xl bg-brand-500 flex items-center justify-center text-white font-bold text-sm">GS</div>
            <span class="font-semibold text-gray-800">GestionSpares</span>
        </a>
    </div>

    <nav class="flex-1 py-4 space-y-1">
        <p class="px-6 font-bold text-gray-900 uppercase tracking-wider mb-2" data-i18n="nav.main">Menu</p>

        <a href="{{ route('dashboard') }}"
           class="inventory-sidebar-link {{ request()->routeIs('dashboard') ? 'inventory-sidebar-link-active' : '' }}">
            <span data-i18n="nav.dashboard">Tableau de bord</span>
        </a>

        @if ($user->hasAnyRole(UserRole::Technician))
            <a href="{{ route('technicien.demandes.index') }}"
               class="inventory-sidebar-link {{ request()->routeIs('technicien.demandes.*') ? 'inventory-sidebar-link-active' : '' }}">
                <span data-i18n="demandes.my_requests">Mes demandes</span>
            </a>
        @endif

        @if ($user->hasAnyRole(UserRole::Manager))
            <a href="{{ route('manager.demandes.index') }}"
               class="inventory-sidebar-link {{ request()->routeIs('manager.demandes.index', 'manager.demandes.show') ? 'inventory-sidebar-link-active' : '' }}">
                <span data-i18n="demandes.to_validate">À valider</span>
            </a>
            <a href="{{ route('manager.demandes.historique') }}"
               class="inventory-sidebar-link {{ request()->routeIs('manager.demandes.historique*') ? 'inventory-sidebar-link-active' : '' }}">
                <span data-i18n="demandes.history">Historique</span>
            </a>
        @endif

        @if ($user->hasAnyRole(UserRole::Storekeeper))
            <a href="{{ route('magasinier.entrees.index') }}"
               class="inventory-sidebar-link {{ request()->routeIs('magasinier.entrees.*') ? 'inventory-sidebar-link-active' : '' }}">
                <span data-i18n="entrees.title">Entrées en stock</span>
            </a>
            <a href="{{ route('magasinier.demandes.index') }}"
               class="inventory-sidebar-link {{ request()->routeIs('magasinier.demandes.*') ? 'inventory-sidebar-link-active' : '' }}">
                <span data-i18n="demandes.to_ship">Sorties à faire</span>
            </a>
        @endif

        @if ($isAdmin)
            <p class="px-6 font-bold text-gray-900 uppercase tracking-wider mt-6 mb-2" data-i18n="nav.admin">Administration</p>
            <a href="{{ route('admin.utilisateurs.index') }}"
               class="inventory-sidebar-link {{ request()->routeIs('admin.utilisateurs.*') ? 'inventory-sidebar-link-active' : '' }}">
                <span data-i18n="nav.users">Utilisateurs</span>
            </a>
            <a href="{{ route('admin.categories.index') }}"
               class="inventory-sidebar-link {{ request()->routeIs('admin.categories.*') ? 'inventory-sidebar-link-active' : '' }}">
                <span>Catégories</span>
            </a>
            <a href="{{ route('admin.emplacements.index') }}"
               class="inventory-sidebar-link {{ request()->routeIs('admin.emplacements.*') ? 'inventory-sidebar-link-active' : '' }}">
                <span data-i18n="emplacements.title">Emplacements</span>
            </a>
            <a href="{{ route('admin.sources.index') }}"
               class="inventory-sidebar-link {{ request()->routeIs('admin.sources.*') ? 'inventory-sidebar-link-active' : '' }}">
                <span data-i18n="sources.title">Sources</span>
            </a>
            <a href="{{ route('admin.sites.index') }}"
               class="inventory-sidebar-link {{ request()->routeIs('admin.sites.*') ? 'inventory-sidebar-link-active' : '' }}">
                <span data-i18n="sites.title">Sites</span>
            </a>
            <a href="{{ route('admin.materiels.index') }}"
               class="inventory-sidebar-link {{ request()->routeIs('admin.materiels.*') ? 'inventory-sidebar-link-active' : '' }}">
                <span data-i18n="materiels.title">Pièces</span>
            </a>
        @endif
    </nav>

    <div class="p-4 border-t border-gray-100">
        @include('components.locale-switcher')
    </div>
</aside>
