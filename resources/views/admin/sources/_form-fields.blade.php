@php
    $nom = old('source_name', $source?->source_name ?? '');
    $isActive = old('is_active', $source?->is_active ?? true);
@endphp
<div>
    <x-input-label :for="'source_name_'.$prefix" data-i18n="sources.name">Nom de la source</x-input-label>
    <x-text-input :id="'source_name_'.$prefix" name="source_name" class="mt-1 block w-full rounded-xl" :value="$nom" required />
    <x-input-error :messages="$errors->get('source_name')" class="mt-2" />
</div>
<div class="mt-4">
    <label class="inline-flex items-center">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked($isActive)>
        <span class="ms-2 text-sm text-gray-700">Source active</span>
    </label>
</div>
