@props(['action', 'method' => 'POST', 'cancelRoute'])

<div class="inventory-card p-6 max-w-2xl">
    <form method="POST" action="{{ $action }}">
        @csrf
        @if (in_array(strtoupper($method), ['PUT', 'PATCH']))
            @method($method)
        @endif
        {{ $slot }}
        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ $cancelRoute }}" class="btn-outline" data-i18n="common.cancel">Annuler</a>
            <button type="submit" class="btn-brand" data-i18n="common.save">Enregistrer</button>
        </div>
    </form>
</div>
