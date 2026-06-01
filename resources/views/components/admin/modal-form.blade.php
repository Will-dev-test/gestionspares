@props(['name', 'title', 'action', 'method' => 'POST', 'maxWidth' => 'lg'])

<x-inventory-modal :name="$name" :title="$title" :maxWidth="$maxWidth">
    <form method="POST" action="{{ $action }}">
        @csrf
        @if (in_array(strtoupper($method), ['PUT', 'PATCH', 'DELETE']))
            @method($method)
        @endif
        {{ $slot }}
        <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
            <button
                type="button"
                class="btn-outline"
                @click="$dispatch('close-modal', '{{ $name }}')"
                data-i18n="common.cancel"
            >Annuler</button>
            <button type="submit" class="btn-brand" data-i18n="common.save">Enregistrer</button>
        </div>
    </form>
</x-inventory-modal>
