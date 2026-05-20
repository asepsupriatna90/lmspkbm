{{-- Unified Button Component --}}
{{-- Supports both <a> (link) and <button> elements --}}
@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'disabled' => false,
    'loading' => false,
    'icon' => null,
    'iconPosition' => 'left',
    'rounded' => false,
    'block' => false,
    'class' => ''
])

@php
    $baseClasses = 'btn';

    $variantClasses = [
        'primary' => 'btn-primary',
        'secondary' => 'btn-secondary',
        'success' => 'btn-success',
        'danger' => 'btn-danger',
        'warning' => 'btn-warning',
        'info' => 'btn-info',
        'light' => 'btn-light text-dark',
        'dark' => 'btn-dark',
        'outline-primary' => 'btn-outline-primary',
        'outline-secondary' => 'btn-outline-secondary',
        'outline-danger' => 'btn-outline-danger',
        'ghost' => 'btn-link',
        'link' => 'btn-link'
    ];

    $sizeClasses = [
        'xs' => 'btn-sm',
        'sm' => 'btn-sm',
        'md' => '',
        'lg' => 'btn-lg',
        'xl' => 'btn-lg'
    ];

    $classes = collect([
        $baseClasses,
        $variantClasses[$variant] ?? $variantClasses['primary'],
        $sizeClasses[$size] ?? $sizeClasses['md'],
        $rounded ? 'rounded-pill' : '',
        $block ? 'w-100' : '',
        $loading ? 'disabled' : '',
        $class
    ])->filter()->implode(' ');
@endphp

@if($href)
    <a href="{{ $href }}" class="{{ $classes }}" {{ $attributes }}>
            @if($loading)
                <div class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></div>
            @elseif($icon && $iconPosition === 'left')
                <i class="{{ $icon }} me-2"></i>
            @endif

        {{ $slot }}

        @if($icon && $iconPosition === 'right')
            <i class="{{ $icon }} ms-2"></i>
        @endif
    </a>
@else
    <button
        type="{{ $type }}"
        class="{{ $classes }}"
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes }}
    >
        @if($loading)
            <div class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></div>
        @elseif($icon && $iconPosition === 'left')
            <i class="{{ $icon }} me-2"></i>
        @endif

        {{ $slot }}

        @if($icon && $iconPosition === 'right')
            <i class="{{ $icon }} ms-2"></i>
        @endif
    </button>
@endif
