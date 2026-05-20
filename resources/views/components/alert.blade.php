@props(['type' => 'info', 'title' => null, 'dismissible' => false, 'icon' => null, 'class' => ''])

@php
    $variant = match($type) {
        'success' => 'success',
        'error', 'danger' => 'danger',
        'warning' => 'warning',
        default => 'info'
    };

    $alertClasses = 'alert alert-' . $variant . ' ' . ($dismissible ? 'alert-dismissible fade show' : '') . ' ' . $class;
    $defaultIcons = [
        'success' => 'fas fa-check-circle',
        'danger' => 'fas fa-exclamation-circle',
        'warning' => 'fas fa-exclamation-triangle',
        'info' => 'fas fa-info-circle'
    ];

    $alertIcon = $icon ?: ($defaultIcons[$variant] ?? $defaultIcons['info']);
@endphp

<div class="{{ $alertClasses }}" role="alert">
    @if($alertIcon)
        <i class="{{ $alertIcon }} me-2"></i>
    @endif

    @if($title)
        <strong>{{ $title }}</strong>
        <div class="mt-1 small d-inline">{{ $slot }}</div>
    @else
        {{ $slot }}
    @endif

    @if($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @endif
</div>
