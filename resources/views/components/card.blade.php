{{-- Card Component --}}
@props([
    'header' => null,
    'description' => null,
    'footer' => null,
    'bgColor' => 'bg-white',
    'borderColor' => 'border-gray-200',
    'shadow' => 'shadow-sm',
    'rounded' => 'rounded-lg',
    'padding' => 'p-6',
    'hover' => false,
    'class' => ''
])

<div class="{{ $bgColor }} {{ $borderColor }} border {{ $shadow }} {{ $rounded }} {{ $hover ? 'hover:shadow-md transition-shadow duration-200' : '' }} {{ $class }}">
    {{-- Header --}}
    @if($header)
        <div class="border-b border-gray-200 px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">{{ $header }}</h3>
            @if($description)
                <p class="mt-1 text-sm text-gray-600">{{ $description }}</p>
            @endif
        </div>
    @endif

    {{-- Body --}}
    <div class="{{ $padding }} {{ $header ? '' : 'pt-6' }}">
        {{ $slot }}
    </div>

    {{-- Footer --}}
    @if($footer)
        <div class="border-t border-gray-200 px-6 py-4 bg-gray-50">
            {{ $footer }}
        </div>
    @endif
</div>