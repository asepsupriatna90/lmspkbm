@props(['id' => 'modal', 'show' => false, 'size' => 'md'])

<div x-data="{ open: @json($show) }" x-show="open" x-cloak class="modal d-block" style="background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered {{ $size === 'sm' ? 'modal-sm' : ($size === 'lg' ? 'modal-lg' : ($size === 'xl' ? 'modal-xl' : '')) }}">
        <div class="modal-content">
            <div class="modal-body">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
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
        'modal-dialog',
        $fullscreen ? 'h-100' : '',
        $sizeClasses[$size] ?? $sizeClasses['md']
    ])->filter()->implode(' ');

    $contentClasses = collect([
        'relative flex flex-col',
        $fullscreen ? 'h-full' : '',
        $scrollable ? 'max-h-full overflow-y-auto' : ''
    ])->filter()->implode(' ');
@endphp

{{-- Modal Container (Bootstrap-styled with Alpine bindings) --}}
<div
    x-data="{ show: {{ $show ? 'true' : 'false' }} }"
    x-show="show"
    id="{{ $modalId }}"
    style="display:none;"
    @keydown.escape.window="if ({{ $keyboard ? 'true' : 'false' }}) show = false"
>
    {{-- Backdrop --}}
    <div x-show="show" style="position:fixed; inset:0; background: rgba(0,0,0,0.5);" @click="if ('{{ $backdrop }}' !== 'static') show = false"></div>

    {{-- Modal Dialog (Bootstrap structure) --}}
    <div x-show="show" class="modal d-block" style="position:fixed; inset:0; z-index:1050;">
        <div class="modal-dialog {{ $size === 'sm' ? 'modal-sm' : ($size === 'lg' ? 'modal-lg' : ($size === 'xl' ? 'modal-xl' : '')) }} {{ $centered ? 'modal-dialog-centered' : '' }}">
            <div class="modal-content">
                @if($title)
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $title }}</h5>
                        <button type="button" class="btn-close" aria-label="Close" @click="show = false"></button>
                    </div>
                @endif

                <div class="modal-body">
                    {{ $slot }}
                </div>

                @hasSection('footer')
                    <div class="modal-footer">
                        @yield('footer')
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>