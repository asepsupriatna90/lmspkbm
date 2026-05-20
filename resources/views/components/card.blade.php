{{-- Unified Card Component --}}
{{-- Supports optional header, description, footer, and hover state --}}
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

<div class="card {{ $class }}">
    @if($header)
        <div class="card-header">
            <h3 class="h5 mb-0">{{ $header }}</h3>
            @if($description)
                <p class="small text-muted mb-0">{{ $description }}</p>
            @endif
        </div>
    @endif

    <div class="card-body {{ $padding }}">
        {{ $slot }}
    </div>

    @if($footer)
        <div class="card-footer bg-light">
            {{ $footer }}
        </div>
    @endif
</div>