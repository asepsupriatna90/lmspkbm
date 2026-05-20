{{-- Loading Overlay Component --}}
@props([
    'show' => false,
    'message' => 'Loading...',
    'spinner' => true,
    'fullscreen' => true,
    'bgColor' => 'rgba(0,0,0,0.5)',
    'textColor' => 'text-white'
])

<div x-show="{{ $show ? 'true' : 'false' }}" x-transition class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="display:none; background: {{ $bgColor }}; z-index:1050;">
    <div class="bg-white rounded shadow p-4 d-flex align-items-center gap-3 {{ $textColor }}">
        @if($spinner)
            <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
        @endif
        <div class="fw-medium">{{ $message }}</div>
    </div>
</div>