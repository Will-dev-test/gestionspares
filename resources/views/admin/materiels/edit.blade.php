<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900" data-i18n="materiels.edit_title">Modifier le matériel</h2>
    </x-slot>

    @include('admin._alerts')

    <x-admin-form-card :action="route('admin.materiels.update', $materiel)" method="PUT" :cancelRoute="route('admin.materiels.index')">
        @include('admin.materiels._form', compact('materiel', 'categories', 'units'))
    </x-admin-form-card>
</x-app-layout>
