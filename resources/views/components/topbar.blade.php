@props([
    'title' => null,
    'subtitle' => null,
])

<div class="mb-4 border-bottom pb-3 d-flex flex-column flex-md-row align-items-md-center justify-content-md-between">
    <div>
        @if($title)
            <h1 class="h4 mb-0">{{ $title }}</h1>
        @endif
        @if($subtitle)
            <p class="small text-muted mb-0">{{ $subtitle }}</p>
        @endif
    </div>
    <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
        {{ $slot }}
    </div>
</div>
