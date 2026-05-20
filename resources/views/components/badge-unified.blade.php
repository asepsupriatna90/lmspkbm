{{-- ================================================================
    BADGE COMPONENT — Unified Status/Label Badge
    
    Usage:
    <x-badge status="success">Aktif</x-badge>
    <x-badge status="warning" size="md">Sedang Berlangsung</x-badge>
    <x-badge status="danger" icon="fas fa-times">Ditolak</x-badge>
    ================================================================ --}}

@props([
    'status' => 'default',      // default|success|warning|danger|info|primary
    'size' => 'sm',             // sm|md|lg
    'icon' => null,             // Optional Font Awesome icon
    'dismissible' => false,     // Show close button
    'class' => '',
])

@php
    $map = [
        'default' => 'bg-secondary text-white',
        'success' => 'bg-success text-white',
        'warning' => 'bg-warning text-dark',
        'danger' => 'bg-danger text-white',
        'info' => 'bg-info text-dark',
        'primary' => 'bg-primary text-white',
    ];

    $sizeMap = ['sm' => 'small','md' => '','lg' => 'fs-5'];
    $badgeClass = $map[$status] ?? $map['default'];
    $sizeClass = $sizeMap[$size] ?? $sizeMap['sm'];
@endphp

<span {{ $attributes->merge(['class' => trim('badge rounded-pill ' . ($badgeClass ?? '') . ' ' . $class)]) }}>
    @if($icon)
        <i class="{{ $icon }} me-1"></i>
    @endif
    <span>{{ $slot }}</span>
    @if($dismissible)
        <button type="button" class="btn-close btn-close-white ms-2" aria-label="Tutup"></button>
    @endif
</span>
