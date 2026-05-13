{{-- Modal Component --}}
@props([
    'id' => null,
    'title' => null,
    'size' => 'md',
    'show' => false,
    'backdrop' => 'static',
    'keyboard' => true,
    'centered' => true,
    'scrollable' => false,
    'fullscreen' => false,
    'class' => ''
])

@php
    $modalId = $id ?: 'modal-' . uniqid();

    $sizeClasses = [
        'sm' => 'max-w-md',
        'md' => 'max-w-lg',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
        '2xl' => 'max-w-6xl',
        '3xl' => 'max-w-7xl',
        'full' => 'max-w-full mx-4'
    ];

    $modalClasses = collect([
        'fixed inset-0 z-50 overflow-y-auto',
        $fullscreen ? 'p-0' : 'p-4',
        $class
    ])->filter()->implode(' ');

    $dialogClasses = collect([
        'relative w-full mx-auto bg-white rounded-lg shadow-xl',
        $fullscreen ? 'h-full rounded-none' : '',
        $sizeClasses[$size] ?? $sizeClasses['md']
    ])->filter()->implode(' ');

    $contentClasses = collect([
        'relative flex flex-col',
        $fullscreen ? 'h-full' : '',
        $scrollable ? 'max-h-full overflow-y-auto' : ''
    ])->filter()->implode(' ');
@endphp

{{-- Modal Container --}}
<div
    x-data="{ show: {{ $show ? 'true' : 'false' }} }"
    x-show="show"
    x-transition:enter="ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    id="{{ $modalId }}"
    class="{{ $modalClasses }}"
    style="display: none;"
    @keydown.escape.window="if ({{ $keyboard ? 'true' : 'false' }}) show = false"
>
    {{-- Backdrop --}}
    <div
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black bg-opacity-50"
        @click="if ('{{ $backdrop }}' !== 'static') show = false"
    ></div>

    {{-- Modal Dialog --}}
    <div
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="{{ $dialogClasses }} {{ $centered ? 'my-auto' : '' }}"
    >
        {{-- Modal Content --}}
        <div class="{{ $contentClasses }}">
            {{-- Header --}}
            @if($title)
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
                    <button
                        @click="show = false"
                        class="text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-full p-1"
                    >
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            {{-- Body --}}
            <div class="flex-1 {{ $title ? 'p-6' : 'p-6 pt-0' }}">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            @hasSection('footer')
                <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200 bg-gray-50">
                    @yield('footer')
                </div>
            @endif
        </div>
    </div>
</div>