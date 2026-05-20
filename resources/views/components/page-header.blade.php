@props([
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'breadcrumbs' => [],
    'class' => '',
    'primaryAction' => null, // ['label' => '', 'route' => '...']
    'secondaryAction' => null,
])

<div {{ $attributes->merge(['class' => "mb-4 {$class}"]) }}>
    @if(!empty($breadcrumbs))
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                @foreach($breadcrumbs as $crumb)
                    <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a></li>
                @endforeach
            </ol>
        </nav>
    @endif

    <div class="d-flex align-items-start justify-content-between">
        <div class="d-flex align-items-start gap-3">
            @if($icon)
                <div class="me-2">
                    <div class="d-inline-flex align-items-center justify-content-center bg-info text-white rounded p-2" style="width:48px;height:48px;">
                        <i class="{{ $icon }}"></i>
                    </div>
                </div>
            @endif

            <div>
                @if($title)
                    <h1 class="h4 mb-0">{{ $title }}</h1>
                @endif
                @if($subtitle)
                    <p class="small text-muted mb-0">{{ $subtitle }}</p>
                @endif
            </div>
        </div>

        <div class="ms-auto d-flex gap-2 align-items-center">
            @if($secondaryAction && Route::has($secondaryAction['route'] ?? ''))
                <a href="{{ route($secondaryAction['route']) }}" class="btn btn-link text-decoration-none">{{ $secondaryAction['label'] }}</a>
            @endif

            @if($primaryAction && Route::has($primaryAction['route'] ?? ''))
                <a href="{{ route($primaryAction['route']) }}" class="btn btn-primary">{{ $primaryAction['label'] }}</a>
            @endif

            @if($slot->isNotEmpty())
                {{ $slot }}
            @endif
        </div>
    </div>
</div>
