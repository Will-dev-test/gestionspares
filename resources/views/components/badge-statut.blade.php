@props(['statut'])

@php
    $value = $statut instanceof \App\Enums\RequestStatus ? $statut->value : $statut;
    $classes = match ($value) {
        'pending' => 'bg-yellow-100 text-yellow-800',
        'partially_approved' => 'bg-blue-100 text-blue-800',
        'approved' => 'bg-green-100 text-green-800',
        'rejected' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-600',
    };
    $labels = [
        'pending' => 'En attente',
        'partially_approved' => 'Partiellement approuvée',
        'approved' => 'Approuvée',
        'rejected' => 'Rejetée',
    ];
@endphp

<span {{ $attributes->merge(['class' => "badge-statut {$classes}"]) }}>
    {{ $labels[$value] ?? $value }}
</span>
