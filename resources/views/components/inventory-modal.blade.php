@props(['name', 'title', 'maxWidth' => 'lg'])

@php
$maxWidth = in_array($maxWidth, ['sm', 'md', 'lg', 'xl', '2xl'], true) ? $maxWidth : 'lg';
@endphp

<x-modal :name="$name" :maxWidth="$maxWidth" focusable>
    <div class="p-6">
        <div class="flex items-center justify-between mb-5 pb-4 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
            <button
                type="button"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition"
                @click="$dispatch('close-modal', '{{ $name }}')"
                aria-label="Fermer"
            >&times;</button>
        </div>
        {{ $slot }}
    </div>
</x-modal>
