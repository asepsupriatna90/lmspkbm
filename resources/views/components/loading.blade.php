{{-- Loading Overlay Component --}}
@props([
    'show' => false,
    'message' => 'Loading...',
    'spinner' => true,
    'fullscreen' => true,
    'bgColor' => 'bg-black/50',
    'textColor' => 'text-white'
])

<div
    x-show="{{ $show ? 'true' : 'false' }}"
    x-transition
    class="{{ $fullscreen ? 'fixed inset-0' : 'absolute inset-0' }} {{ $bgColor }} flex items-center justify-center z-50"
    style="display: none;"
>
    <div class="bg-white rounded-lg shadow-xl p-6 flex items-center space-x-4">
        @if($spinner)
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        @endif
        <div class="text-gray-700 font-medium">{{ $message }}</div>
    </div>
</div>