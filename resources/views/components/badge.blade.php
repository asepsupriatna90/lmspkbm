@props(['type' => 'secondary', 'class' => ''])

@php
    $map = [
        'primary' => 'bg-primary text-white',
        'secondary' => 'bg-secondary text-white',
        'info' => 'bg-info text-white',
        'success' => 'bg-success text-white',
        'warning' => 'bg-warning text-dark',
        'danger' => 'bg-danger text-white',
        'light' => 'bg-light text-dark',
        'dark' => 'bg-dark text-white',
    ];

    $color = $map[$type] ?? $map['secondary'];
    $classes = 'badge rounded-pill ' . $class;
    $colorClass = str_replace(' ', ' ', $color);
    // Prefer using Bootstrap `badge` variants where appropriate
    $variantClass = match($type) {
        'primary' => 'bg-primary',
        'secondary' => 'bg-secondary',
        'info' => 'bg-info',
        'success' => 'bg-success',
        'warning' => 'bg-warning text-dark',
        'danger' => 'bg-danger',
        'light' => 'bg-light text-dark',
        'dark' => 'bg-dark',
        default => 'bg-secondary'
    };
@endphp

<span {{ $attributes->merge(['class' => trim('badge rounded-pill ' . ($variantClass ?? '') . ' ' . $class)]) }}>
    {{ $slot }}
</span>