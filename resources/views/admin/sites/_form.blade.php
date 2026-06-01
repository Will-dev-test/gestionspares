<div>
    <x-input-label for="site_name" value="Nom du site" data-i18n="sites.name" />
    <x-text-input id="site_name" name="site_name" type="text" class="mt-1 block w-full rounded-xl"
        :value="old('site_name', $site->site_name ?? '')" required />
    <x-input-error :messages="$errors->get('site_name')" class="mt-2" />
</div>
<div class="mt-4">
    <label class="inline-flex items-center">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked(old('is_active', $site->is_active ?? true))>
        <span class="ms-2 text-sm text-gray-700">Site actif</span>
    </label>
</div>
