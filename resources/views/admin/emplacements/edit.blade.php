<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900" data-i18n="emplacements.edit_title">Modifier l'emplacement</h2>
    </x-slot>

    @include('admin._alerts')

    <x-admin-form-card :action="route('admin.emplacements.update', $emplacement)" method="PUT" :cancelRoute="route('admin.emplacements.index')">
        @include('admin.emplacements._form', compact('emplacement'))
    </x-admin-form-card>
</x-app-layout>
