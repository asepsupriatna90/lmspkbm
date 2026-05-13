{{-- Alert Component --}}
@props([
    'type' => 'info',
    'title' => null,
    'dismissible' => false,
    'icon' => null,
    'class' => ''
])

@php
    $alertTypes = [
        'success' => [
            'bg' => 'bg-green-50',
            'border' => 'border-green-200',
            'text' => 'text-green-800',
            'icon' => 'fas fa-check-circle',
            'iconColor' => 'text-green-400'
        ],
        'error' => [
            'bg' => 'bg-red-50',
            'border' => 'border-red-200',
            'text' => 'text-red-800',
            'icon' => 'fas fa-exclamation-circle',
            'iconColor' => 'text-red-400'
        ],
        'warning' => [
            'bg' => 'bg-yellow-50',
            'border' => 'border-yellow-200',
            'text' => 'text-yellow-800',
            'icon' => 'fas fa-exclamation-triangle',
            'iconColor' => 'text-yellow-400'
        ],
        'info' => [
            'bg' => 'bg-blue-50',
            'border' => 'border-blue-200',
            'text' => 'text-blue-800',
            'icon' => 'fas fa-info-circle',
            'iconColor' => 'text-blue-400'
        ]
    ];

    $config = $alertTypes[$type] ?? $alertTypes['info'];
    $alertIcon = $icon ?: $config['icon'];
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    x-transition
    class="border rounded-lg p-4 {{ $config['bg'] }} {{ $config['border'] }} {{ $class }}"
    role="alert"
>
    <div class="flex">
        {{-- Icon --}}
        @if($alertIcon)
            <div class="flex-shrink-0">
                <i class="{{ $alertIcon }} {{ $config['iconColor'] }}"></i>
            </div>
        @endif

        {{-- Content --}}
        <div class="flex-1 {{ $alertIcon ? 'ml-3' : '' }}">
            @if($title)
                <h3 class="text-sm font-medium {{ $config['text'] }}">
                    {{ $title }}
                </h3>
            @endif
            <div class="text-sm {{ $config['text'] }} {{ $title ? 'mt-2' : '' }}">
                {{ $slot }}
            </div>
        </div>

        {{-- Dismiss Button --}}
        @if($dismissible)
            <div class="flex-shrink-0 ml-auto pl-3">
                <button
                    @click="show = false"
                    type="button"
                    class="inline-flex rounded-md p-1.5 {{ $config['text'] }} hover:bg-black hover:bg-opacity-5 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2"
                >
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif
    </div>
</div>
        'error' => '✕',
        'warning' => '⚠',
        'info' => 'ℹ',
    ];
    return '<span class="text-lg">' . ($icons[$type ?? 'info'] ?? $icons['info']) . '</span>';
}
@endphp
