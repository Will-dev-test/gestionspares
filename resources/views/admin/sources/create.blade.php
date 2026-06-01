<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900" data-i18n="sources.create_title">Nouvelle source</h2>
    </x-slot>

    @include('admin._alerts')

    <x-admin-form-card :action="route('admin.sources.store')" :cancelRoute="route('admin.sources.index')">
        @include('admin.sources._form', compact('source'))
    </x-admin-form-card>
</x-app-layout>
