{{-- ================================================================
    ALERT COMPONENT — Unified Alert Box
    
    Usage:
    <x-alert type="success">Berhasil disimpan!</x-alert>
    <x-alert type="error" icon="fas fa-exclamation-circle" dismissible>
        Terjadi kesalahan. Silakan coba lagi.
    </x-alert>
    ================================================================ --}}

@props([
    'type' => 'info',           // success|error|warning|info
    'title' => null,            // Optional title
    'icon' => null,             // Optional Font Awesome icon
    'dismissible' => false,     // Show close button
    'class' => '',
])
@php
    $map = [
        'success' => 'success',
        'error' => 'danger',
        'warning' => 'warning',
        'info' => 'info',
    ];
    $variant = $map[$type] ?? 'info';
    $classes = 'alert alert-' . $variant . ' ' . ($dismissible ? 'alert-dismissible fade show' : '') . ' ' . $class;
    $defaultIcons = [
        'success' => 'fas fa-check-circle',
        'danger' => 'fas fa-exclamation-circle',
        'warning' => 'fas fa-exclamation-triangle',
        'info' => 'fas fa-info-circle',
    ];
    $iconClass = $icon ?: ($defaultIcons[$variant] ?? $defaultIcons['info']);
@endphp

<div role="alert" {{ $attributes->merge(['class' => $classes]) }}>
    <div class="d-flex align-items-start">
        @if($iconClass)
            <div class="me-3"><i class="{{ $iconClass }} fa-lg"></i></div>
        @endif

        <div class="flex-grow-1">
            @if($title)
                <h6 class="mb-1">{{ $title }}</h6>
            @endif
            <div class="small mb-0 text-muted">{{ $slot }}</div>
        </div>

        @if($dismissible)
            <button type="button" class="btn-close ms-3" data-bs-dismiss="alert" aria-label="Tutup"></button>
        @endif
    </div>
</div>
</div>
