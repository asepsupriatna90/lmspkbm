{{-- Button Component --}}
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
    $baseClasses = 'inline-flex items-center justify-center font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';

    $variantClasses = [
        'primary' => 'bg-blue-600 hover:bg-blue-700 text-white focus:ring-blue-500 shadow-sm',
        'secondary' => 'bg-gray-600 hover:bg-gray-700 text-white focus:ring-gray-500 shadow-sm',
        'success' => 'bg-green-600 hover:bg-green-700 text-white focus:ring-green-500 shadow-sm',
        'danger' => 'bg-red-600 hover:bg-red-700 text-white focus:ring-red-500 shadow-sm',
        'warning' => 'bg-yellow-600 hover:bg-yellow-700 text-white focus:ring-yellow-500 shadow-sm',
        'info' => 'bg-cyan-600 hover:bg-cyan-700 text-white focus:ring-cyan-500 shadow-sm',
        'light' => 'bg-gray-100 hover:bg-gray-200 text-gray-900 focus:ring-gray-500 border border-gray-300',
        'dark' => 'bg-gray-800 hover:bg-gray-900 text-white focus:ring-gray-500 shadow-sm',
        'outline-primary' => 'border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white focus:ring-blue-500',
        'outline-secondary' => 'border border-gray-600 text-gray-600 hover:bg-gray-600 hover:text-white focus:ring-gray-500',
        'outline-danger' => 'border border-red-600 text-red-600 hover:bg-red-600 hover:text-white focus:ring-red-500',
        'ghost' => 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:ring-gray-500',
        'link' => 'text-blue-600 hover:text-blue-800 underline-offset-4 hover:underline focus:ring-blue-500'
    ];

    $sizeClasses = [
        'xs' => 'px-2.5 py-1.5 text-xs rounded',
        'sm' => 'px-3 py-2 text-sm rounded-md',
        'md' => 'px-4 py-2 text-sm rounded-md',
        'lg' => 'px-4 py-2 text-base rounded-md',
        'xl' => 'px-6 py-3 text-base rounded-md'
    ];

    $classes = collect([
        $baseClasses,
        $variantClasses[$variant] ?? $variantClasses['primary'],
        $sizeClasses[$size] ?? $sizeClasses['md'],
        $rounded ? 'rounded-full' : '',
        $block ? 'w-full' : '',
        $loading ? 'cursor-wait' : '',
        $class
    ])->filter()->implode(' ');
@endphp

@if($href)
    <a href="{{ $href }}" class="{{ $classes }}" {{ $attributes }}>
        @if($loading)
            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-current mr-2"></div>
        @elseif($icon && $iconPosition === 'left')
            <i class="{{ $icon }} mr-2"></i>
        @endif

        {{ $slot }}

        @if($icon && $iconPosition === 'right')
            <i class="{{ $icon }} ml-2"></i>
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
            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-current mr-2"></div>
        @elseif($icon && $iconPosition === 'left')
            <i class="{{ $icon }} mr-2"></i>
        @endif

        {{ $slot }}

        @if($icon && $iconPosition === 'right')
            <i class="{{ $icon }} ml-2"></i>
        @endif
    </button>
@endif
