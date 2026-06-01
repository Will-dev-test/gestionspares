@php
    $sparesJson = $spares->map(fn ($s) => [
        'id' => $s->id,
        'label' => $s->spare_name.' ('.$s->reference.')',
    ])->values();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="text-2xl font-bold text-gray-900" data-i18n="demandes.new">Nouvelle demande</h2>
            <a href="{{ route('technicien.demandes.index') }}" class="btn-outline" data-i18n="common.cancel">Annuler</a>
        </div>
    </x-slot>

    <div class="inventory-card p-6 max-w-3xl">
        <form method="POST" action="{{ route('technicien.demandes.store') }}"
            x-data="{
                spares: @js($sparesJson),
                items: @js($initialItems),
                addItem() {
                    if (! this.canAddLine()) return;
                    this.items.push({ spare_id: '', quantity_requested: '' });
                },
                removeItem(i) {
                    this.items.splice(i, 1);
                },
                selectedSpareIds(excludeIndex) {
                    return this.items
                        .filter((_, i) => i !== excludeIndex)
                        .map(item => String(item.spare_id))
                        .filter(Boolean);
                },
                availableSpares(index) {
                    const taken = this.selectedSpareIds(index);
                    return this.spares.filter(s => ! taken.includes(String(s.id)));
                },
                canAddLine() {
                    const filled = this.items.filter(i => i.spare_id).length;
                    return filled < this.spares.length;
                },
                onSpareChange(index) {
                    const id = String(this.items[index].spare_id);
                    if (! id) return;
                    this.items.forEach((item, i) => {
                        if (i !== index && String(item.spare_id) === id) {
                            item.spare_id = '';
                        }
                    });
                }
            }">
            @csrf
            <div class="grid grid-cols-1 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="sites.title">Site</label>
                    <select name="site_id" class="w-full rounded-xl border-gray-200" required>
                        <option value="">—</option>
                        @foreach ($sites as $site)
                            <option value="{{ $site->id }}" @selected(old('site_id') == $site->id)>{{ $site->site_name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('site_id')" class="mt-2" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="demandes.reason">Motif</label>
                    <textarea name="reason" rows="2" class="w-full rounded-xl border-gray-200" required>{{ old('reason') }}</textarea>
                    <x-input-error :messages="$errors->get('reason')" class="mt-2" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="demandes.notes">Notes (optionnel)</label>
                    <textarea name="notes" rows="2" class="w-full rounded-xl border-gray-200">{{ old('notes') }}</textarea>
                </div>
            </div>

            <x-input-error :messages="$errors->get('items')" class="mb-4" />

            <template x-for="(item, index) in items" :key="index">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 p-4 rounded-xl bg-gray-50 border border-gray-100">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="demandes.spare">Pièce</label>
                        <select :name="'items['+index+'][spare_id]'" x-model="item.spare_id"
                            @change="onSpareChange(index)"
                            class="w-full rounded-xl border-gray-200" required>
                            <option value="">—</option>
                            <template x-for="spare in availableSpares(index)" :key="spare.id">
                                <option :value="spare.id" x-text="spare.label"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" data-i18n="demandes.qty">Quantité</label>
                        <input type="number" min="1" :name="'items['+index+'][quantity_requested]'"
                            x-model="item.quantity_requested" class="w-full rounded-xl border-gray-200" required>
                    </div>
                    <div class="flex items-end">
                        <button type="button" @click="removeItem(index)" class="text-red-600 text-sm"
                            x-show="items.length > 1" data-i18n="demandes.remove_line">Retirer</button>
                    </div>
                </div>
            </template>

            <button type="button" @click="addItem()" class="btn-outline mb-4 text-sm"
                :disabled="!canAddLine()" :class="{ 'opacity-50 cursor-not-allowed': !canAddLine() }"
                data-i18n="demandes.add_line">+ Ligne</button>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="btn-brand" data-i18n="common.save">Enregistrer</button>
            </div>
        </form>
    </div>
</x-app-layout>
