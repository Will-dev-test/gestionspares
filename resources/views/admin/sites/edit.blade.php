<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900" data-i18n="sites.edit_title">Modifier le site</h2>
    </x-slot>

    @include('admin._alerts')

    <x-admin-form-card :action="route('admin.sites.update', $site)" method="PUT" :cancelRoute="route('admin.sites.index')">
        @include('admin.sites._form', compact('site'))
    </x-admin-form-card>
</x-app-layout>
