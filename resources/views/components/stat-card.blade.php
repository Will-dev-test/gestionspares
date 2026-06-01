@props(['label' => '', 'value', 'hint' => null, 'variant' => 'orange', 'i18nLabel' => null])

@php
    $variantClass = match ($variant) {
        'green' => 'stat-card-green',
        'blue' => 'stat-card-blue',
        'yellow' => 'stat-card-yellow',
        default => 'stat-card-orange',
    };
@endphp

<div {{ $attributes->merge(['class' => "stat-card {$variantClass}"]) }}>
    <p class="text-sm text-gray-600" @if($i18nLabel) data-i18n="{{ $i18nLabel }}" @endif>{{ $label }}</p>
    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $value }}</p>
    @if ($hint)
        <p class="text-xs text-gray-500 mt-1">{{ $hint }}</p>
    @endif
</div>
