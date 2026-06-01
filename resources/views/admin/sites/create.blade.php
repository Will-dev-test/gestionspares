<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900" data-i18n="sites.create_title">Nouveau site</h2>
    </x-slot>

    @include('admin._alerts')

    <x-admin-form-card :action="route('admin.sites.store')" :cancelRoute="route('admin.sites.index')">
        @include('admin.sites._form', compact('site'))
    </x-admin-form-card>
</x-app-layout>
