@php
    use App\Enums\SpareUnit;
    $name = old('spare_name', $materiel?->spare_name ?? '');
    $ref = old('reference', $materiel?->reference ?? '');
    $categoryId = old('category_id', $materiel?->category_id ?? '');
    $serial = (bool) old('has_serial', $materiel?->has_serial ?? false);
    $unit = old('unit', $materiel->exists
        ? SpareUnit::fromStored($materiel->unit)->value
        : SpareUnit::Piece->value);
    $minQty = old('min_quantity', $materiel?->min_quantity ?? 10);
    $desc = old('description', $materiel?->description ?? '');
    $isActive = old('is_active', $materiel?->is_active ?? true);
@endphp
<div>
    <x-input-label :for="'spare_name_'.$prefix" data-i18n="materiels.name">Nom de la pièce</x-input-label>
    <x-text-input :id="'spare_name_'.$prefix" name="spare_name" class="mt-1 block w-full rounded-xl" :value="$name" required />
    <x-input-error :messages="$errors->get('spare_name')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label :for="'reference_'.$prefix" data-i18n="materiels.reference">Référence</x-input-label>
    <x-text-input :id="'reference_'.$prefix" name="reference" class="mt-1 block w-full rounded-xl" :value="$ref" required />
    <x-input-error :messages="$errors->get('reference')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label :for="'category_id_'.$prefix">Catégorie</x-input-label>
    <select id="category_id_{{ $prefix }}" name="category_id" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm" required>
        <option value="">—</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>{{ $category->category_name }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
</div>
<div class="mt-4">
    <label class="inline-flex items-center">
        <input type="hidden" name="has_serial" value="0">
        <input type="checkbox" id="has_serial_{{ $prefix }}" name="has_serial" value="1"
            class="rounded border-gray-300 text-orange-600 focus:ring-orange-500" @checked($serial)>
        <span class="ms-2 text-sm text-gray-700" data-i18n="materiels.serial">Suivi par numéro de série</span>
    </label>
    <x-input-error :messages="$errors->get('has_serial')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label :for="'unit_'.$prefix" data-i18n="materiels.unit">Unité</x-input-label>
    <select id="unit_{{ $prefix }}" name="unit" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm" required>
        @foreach ($units as $u)
            <option value="{{ $u->value }}" @selected($unit === $u->value) data-i18n="{{ $u->translationKey() }}"></option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('unit')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label :for="'min_quantity_'.$prefix">Seuil d'alerte</x-input-label>
    <x-text-input :id="'min_quantity_'.$prefix" name="min_quantity" type="number" min="0" class="mt-1 block w-full rounded-xl" :value="$minQty" required />
    <x-input-error :messages="$errors->get('min_quantity')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label :for="'description_'.$prefix" data-i18n="materiels.description">Description</x-input-label>
    <textarea id="description_{{ $prefix }}" name="description" rows="3"
        class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm">{{ $desc }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>
<div class="mt-4">
    <label class="inline-flex items-center">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked($isActive)>
        <span class="ms-2 text-sm text-gray-700">Pièce active</span>
    </label>
</div>
