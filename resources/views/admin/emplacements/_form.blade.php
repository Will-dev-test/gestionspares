<div>
    <x-input-label for="location_name" value="Nom de l'emplacement" data-i18n="emplacements.name" />
    <x-text-input id="location_name" name="location_name" type="text" class="mt-1 block w-full rounded-xl"
        :value="old('location_name', $emplacement->location_name ?? '')" required maxlength="10" />
    <x-input-error :messages="$errors->get('location_name')" class="mt-2" />
</div>
<div class="mt-4">
    <label class="inline-flex items-center">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked(old('is_active', $emplacement->is_active ?? true))>
        <span class="ms-2 text-sm text-gray-700">Emplacement actif</span>
    </label>
</div>
