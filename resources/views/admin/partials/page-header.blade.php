@props(['title', 'addLabel' => 'Ajouter', 'modalName' => 'create'])

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">{{ $title }}</h2>
        @isset($subtitle)
            <p class="text-sm text-gray-500 mt-1">{{ $subtitle }}</p>
        @endisset
    </div>
    @isset($addButton)
        {{ $addButton }}
    @else
        <button type="button" class="btn-brand" @click="$dispatch('open-modal', '{{ $modalName }}')">
            {{ $addLabel }}
        </button>
    @endisset
</div>
