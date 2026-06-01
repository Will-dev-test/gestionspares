@php
    $sparesMeta = $spares->map(fn ($s) => [
        'id' => $s->id,
        'has_serial' => $s->has_serial,
        'label' => $s->spare_name.' ('.$s->reference.')',
    ])->values();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="text-2xl font-bold text-gray-900" data-i18n="entrees.create_title">Nouvelle entrée</h2>
            <a href="{{ route('magasinier.entrees.index') }}" class="btn-outline" data-i18n="common.cancel">Annuler</a>
        </div>
    </x-slot>

    <div class="inventory-card p-6 max-w-2xl"
        x-data="{
            spareId: '{{ old('spare_id', '') }}',
            spares: @js($sparesMeta),
            get selected() {
                return this.spares.find(s => String(s.id) === String(this.spareId));
            },
            get hasSerial() {
                return this.selected?.has_serial === true;
            }
        }">
        <form method="POST" action="{{ route('magasinier.entrees.store') }}">
            @csrf

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="demandes.spare">Pièce</label>
                    <select name="spare_id" x-model="spareId" class="w-full rounded-xl border-gray-200" required>
                        <option value="">—</option>
                        @foreach ($spares as $spare)
                            <option value="{{ $spare->id }}">{{ $spare->spare_name }} ({{ $spare->reference }})</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('spare_id')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="emplacements.title">Emplacement</label>
                    <select name="location_id" class="w-full rounded-xl border-gray-200" required>
                        <option value="">—</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>{{ $location->location_name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('location_id')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="sources.title">Source</label>
                    <select name="source_id" class="w-full rounded-xl border-gray-200" required>
                        <option value="">—</option>
                        @foreach ($sources as $source)
                            <option value="{{ $source->id }}" @selected(old('source_id') == $source->id)>{{ $source->source_name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('source_id')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="entrees.supplied_at">Date d'entrée</label>
                    <input type="datetime-local" name="supplied_at"
                        value="{{ old('supplied_at', now()->format('Y-m-d\TH:i')) }}"
                        class="w-full rounded-xl border-gray-200" required>
                    <x-input-error :messages="$errors->get('supplied_at')" class="mt-2" />
                </div>

                <template x-if="hasSerial">
                    <div class="space-y-4 p-4 rounded-xl bg-gray-50 border border-gray-100">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="entrees.serial">N° de série</label>
                            <input type="text" name="serial_number" value="{{ old('serial_number') }}"
                                class="w-full rounded-xl border-gray-200" :required="hasSerial">
                            <x-input-error :messages="$errors->get('serial_number')" class="mt-2" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="entrees.condition">État</label>
                            <select name="condition" class="w-full rounded-xl border-gray-200" :required="hasSerial">
                                <option value="">—</option>
                                <option value="new" @selected(old('condition') === 'new') data-i18n="entrees.condition_new">Neuf</option>
                                <option value="repaired" @selected(old('condition') === 'repaired') data-i18n="entrees.condition_repaired">Réparé</option>
                                <option value="reused" @selected(old('condition') === 'reused') data-i18n="entrees.condition_reused">Réutilisé</option>
                            </select>
                            <x-input-error :messages="$errors->get('condition')" class="mt-2" />
                        </div>
                    </div>
                </template>

                <template x-if="spareId && !hasSerial">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 rounded-xl bg-gray-50 border border-gray-100">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="entrees.qty_new">Quantité neuve</label>
                            <input type="number" name="quantity_new" min="0" value="{{ old('quantity_new', 0) }}"
                                class="w-full rounded-xl border-gray-200">
                            <x-input-error :messages="$errors->get('quantity_new')" class="mt-2" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="entrees.qty_repaired">Quantité réparée</label>
                            <input type="number" name="quantity_repaired" min="0" value="{{ old('quantity_repaired', 0) }}"
                                class="w-full rounded-xl border-gray-200">
                            <x-input-error :messages="$errors->get('quantity_repaired')" class="mt-2" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="entrees.qty_reused">Quantité réutilisée</label>
                            <input type="number" name="quantity_reused" min="0" value="{{ old('quantity_reused', 0) }}"
                                class="w-full rounded-xl border-gray-200">
                            <x-input-error :messages="$errors->get('quantity_reused')" class="mt-2" />
                        </div>
                    </div>
                </template>

                <div x-show="spareId">
                    <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="stock.comment">Commentaire (optionnel)</label>
                    <textarea name="comment" rows="2" class="w-full rounded-xl border-gray-200">{{ old('comment') }}</textarea>
                    <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                <button type="submit" class="btn-brand" data-i18n="common.save">Enregistrer</button>
            </div>
        </form>
    </div>
</x-app-layout>
