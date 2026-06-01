<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900" data-i18n="categories.edit_title">Modifier la catégorie</h2>
    </x-slot>

    @include('admin._alerts')

    <x-admin-form-card :action="route('admin.categories.update', $category)" method="PUT" :cancelRoute="route('admin.categories.index')">
        @include('admin.categories._form', compact('category'))
    </x-admin-form-card>
</x-app-layout>
