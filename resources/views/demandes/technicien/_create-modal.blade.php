<x-inventory-modal name="demande-create" title="Nouvelle demande" maxWidth="2xl">
        <form method="POST" action="{{ route('technicien.demandes.store') }}"
            x-data="{ items: [{}], addItem() { this.items.push({}); }, removeItem(i) { this.items.splice(i, 1); } }">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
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
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Motif</label>
                    <textarea name="reason" rows="2" class="w-full rounded-xl border-gray-200" required>{{ old('reason') }}</textarea>
                    <x-input-error :messages="$errors->get('reason')" class="mt-2" />
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes (optionnel)</label>
                    <textarea name="notes" rows="2" class="w-full rounded-xl border-gray-200">{{ old('notes') }}</textarea>
                </div>
            </div>

            <template x-for="(item, index) in items" :key="index">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 p-4 rounded-xl bg-gray-50 border border-gray-100">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pièce</label>
                        <select :name="'items['+index+'][spare_id]'" class="w-full rounded-xl border-gray-200" required>
                            <option value="">—</option>
                            @foreach ($spares as $spare)
                                <option value="{{ $spare->id }}">{{ $spare->spare_name }} ({{ $spare->reference }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantité</label>
                        <input type="number" min="1" :name="'items['+index+'][quantity_requested]'" class="w-full rounded-xl border-gray-200" required>
                    </div>
                    <div class="flex items-end">
                        <button type="button" @click="removeItem(index)" class="text-red-600 text-sm" x-show="items.length > 1">Retirer</button>
                    </div>
                </div>
            </template>
            <button type="button" @click="addItem()" class="btn-outline mb-4 text-sm">+ Ligne</button>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" class="btn-outline" @click="$dispatch('close-modal', 'demande-create')">Annuler</button>
                <button type="submit" class="btn-brand">Enregistrer</button>
            </div>
        </form>
</x-inventory-modal>
