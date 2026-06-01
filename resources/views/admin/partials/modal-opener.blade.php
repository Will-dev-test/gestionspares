@if ($errors->any() && session('modal'))
    <div x-data x-init="$dispatch('open-modal', '{{ session('modal') }}')"></div>
@endif
@if (session('open_modal'))
    <div x-data x-init="$dispatch('open-modal', '{{ session('open_modal') }}')"></div>
@endif
