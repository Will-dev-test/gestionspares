<div>
    <x-input-label for="category_name" value="Nom de la catégorie" />
    <x-text-input id="category_name" name="category_name" type="text" class="mt-1 block w-full rounded-xl"
        :value="old('category_name', $category->category_name ?? '')" required maxlength="50" />
    <x-input-error :messages="$errors->get('category_name')" class="mt-2" />
</div>
<div class="mt-4">
    <label class="inline-flex items-center">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked(old('is_active', $category->is_active ?? true))>
        <span class="ms-2 text-sm text-gray-700">Catégorie active</span>
    </label>
</div>
