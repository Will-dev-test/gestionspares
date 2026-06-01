<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900" data-i18n="users.edit_title">Modifier l'utilisateur</h2>
    </x-slot>

    @include('admin._alerts')

    <x-admin-form-card :action="route('admin.utilisateurs.update', $utilisateur)" method="PUT" :cancelRoute="route('admin.utilisateurs.index')">
        @include('admin.utilisateurs._form', compact('utilisateur', 'roles'))
    </x-admin-form-card>
</x-app-layout>
