<header class="inventory-topbar">
    <div>
        @isset($headerTitle)
            <h1 class="text-xl font-semibold text-gray-900">{{ $headerTitle }}</h1>
        @endisset
        @isset($headerSubtitle)
            <p class="text-sm text-gray-500 mt-0.5">{{ $headerSubtitle }}</p>
        @endisset
    </div>

    <x-dropdown align="right" width="w-56" contentClasses="py-2 bg-white rounded-xl border border-gray-100 shadow-lg">
        <x-slot name="trigger">
            <button type="button" class="flex items-center gap-3 rounded-xl px-2 py-1.5 hover:bg-gray-50 transition focus:outline-none focus:ring-2 focus:ring-orange-500/30">
                <div class="text-end hidden sm:block">
                    <p class="text-sm font-medium text-gray-800">{{ auth()->user()->full_name }}</p>
                    <p class="text-xs text-gray-500" data-i18n="{{ auth()->user()->role->translationKey() }}"></p>
                </div>
                <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-semibold text-sm shrink-0">
                    {{ strtoupper(substr(auth()->user()->firstname, 0, 1)) }}{{ strtoupper(substr(auth()->user()->lastname, 0, 1)) }}
                </div>
                <svg class="w-4 h-4 text-gray-400 hidden sm:block" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </x-slot>

        <x-slot name="content">
            <div class="px-4 py-2 border-b border-gray-100 sm:hidden">
                <p class="text-sm font-medium text-gray-800">{{ auth()->user()->full_name }}</p>
                <p class="text-xs text-gray-500" data-i18n="{{ auth()->user()->role->translationKey() }}"></p>
            </div>
            <x-dropdown-link :href="route('profile.edit')" class="rounded-lg mx-1">
                <span data-i18n="nav.profile">Profil</span>
            </x-dropdown-link>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-dropdown-link :href="route('logout')"
                    onclick="event.preventDefault(); this.closest('form').submit();"
                    class="rounded-lg mx-1 text-red-600 hover:text-red-700">
                    <span data-i18n="nav.logout">Déconnexion</span>
                </x-dropdown-link>
            </form>
        </x-slot>
    </x-dropdown>
</header>
