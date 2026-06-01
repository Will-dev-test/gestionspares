@if (session('status'))
    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md text-sm" data-i18n="referentials.saved_success">
        Opération réussie.
    </div>
@endif

@if ($errors->has('suppression'))
    <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-md text-sm">
        {{ $errors->first('suppression') }}
    </div>
@endif
