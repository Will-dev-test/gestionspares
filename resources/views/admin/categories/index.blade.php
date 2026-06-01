<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="text-2xl font-bold text-gray-900" data-i18n="categories.title">Catégories</h2>
            <a href="{{ route('admin.categories.create') }}" class="btn-brand" data-i18n="categories.add">Ajouter</a>
        </div>
    </x-slot>

    @include('admin._alerts')

    <div class="inventory-card overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-start" data-i18n="categories.title">Nom</th>
                    <th class="px-4 py-3 text-start" data-i18n="users.status">État</th>
                    <th class="px-4 py-3 text-end" data-i18n="users.actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-t hover:bg-gray-50/80">
                        <td class="px-4 py-3 font-medium">{{ $category->category_name }}</td>
                        <td class="px-4 py-3">@include('admin.partials.active-badge', ['active' => $category->is_active])</td>
                        <td class="px-4 py-3 text-end space-x-2">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                                class="text-sm text-orange-600 hover:text-orange-700" data-i18n="users.edit">Modifier</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline"
                                onsubmit="return confirm('Supprimer ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:text-red-700" data-i18n="users.delete">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-10 text-center text-gray-500" data-i18n="referentials.empty">Aucun enregistrement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
