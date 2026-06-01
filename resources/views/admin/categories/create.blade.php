<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900" data-i18n="categories.create_title">Nouvelle catégorie</h2>
    </x-slot>

    @include('admin._alerts')

    <x-admin-form-card :action="route('admin.categories.store')" :cancelRoute="route('admin.categories.index')">
        @include('admin.categories._form', compact('category'))
    </x-admin-form-card>
</x-app-layout>
