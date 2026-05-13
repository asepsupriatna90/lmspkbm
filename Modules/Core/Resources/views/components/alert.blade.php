@props(['type' => 'info', 'dismissible' => false])

@php
    $classes = [
        'info' => 'bg-blue-50 border-blue-200 text-blue-800',
        'success' => 'bg-green-50 border-green-200 text-green-800',
        'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-800',
        'error' => 'bg-red-50 border-red-200 text-red-800',
    ];

    $icons = [
        'info' => 'ℹ️',
        'success' => '✅',
        'warning' => '⚠️',
        'error' => '❌',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'border-l-4 p-4 ' . ($classes[$type] ?? $classes['info'])]) }}>
    <div class="flex">
        <div class="flex-shrink-0">
            <span class="text-lg">{{ $icons[$type] ?? $icons['info'] }}</span>
        </div>
        <div class="ml-3 flex-1">
            {{ $slot }}
        </div>
        @if($dismissible)
            <div class="ml-auto pl-3">
                <div class="-mx-1.5 -my-1.5">
                    <button type="button" class="inline-flex rounded-md p-1.5 focus:outline-none focus:ring-2 focus:ring-offset-2">
                        <span class="sr-only">Dismiss</span>
                        <span>×</span>
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>