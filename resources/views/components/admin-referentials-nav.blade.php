<x-dropdown align="left" width="56">
    <x-slot name="trigger">
        <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-gray-500 bg-white hover:text-gray-700">
            <span data-i18n="nav.referentials">Référentiels</span>
            <svg class="ms-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>
    </x-slot>
    <x-slot name="content">
        <x-dropdown-link :href="route('admin.categories.index')">
            <span>Catégories</span>
        </x-dropdown-link>
        <x-dropdown-link :href="route('admin.emplacements.index')">
            <span data-i18n="emplacements.title">Emplacements</span>
        </x-dropdown-link>
        <x-dropdown-link :href="route('admin.sources.index')">
            <span data-i18n="sources.title">Sources</span>
        </x-dropdown-link>
        <x-dropdown-link :href="route('admin.sites.index')">
            <span data-i18n="sites.title">Sites</span>
        </x-dropdown-link>
        <x-dropdown-link :href="route('admin.materiels.index')">
            <span data-i18n="materiels.title">Pièces</span>
        </x-dropdown-link>
    </x-slot>
</x-dropdown>
