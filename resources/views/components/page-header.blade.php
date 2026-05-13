@props([
    'title' => null,
    'subtitle' => null,
    'primaryAction' => null, // ['label' => '', 'route' => '...']
    'secondaryAction' => null,
])

<div class="bg-white shadow-sm rounded p-4 mb-6">
    <div class="flex items-start justify-between">
        <div>
            @if($title)
                <h1 class="text-xl font-semibold">{{ $title }}</h1>
            @endif
            @if($subtitle)
                <p class="text-sm text-gray-500">{{ $subtitle }}</p>
            @endif
        </div>

        <div class="flex items-center space-x-2">
            @if($secondaryAction && Route::has($secondaryAction['route'] ?? ''))
                <a href="{{ route($secondaryAction['route']) }}" class="btn btn-ghost">{{ $secondaryAction['label'] }}</a>
            @endif

            @if($primaryAction && Route::has($primaryAction['route'] ?? ''))
                <a href="{{ route($primaryAction['route']) }}" class="btn btn-primary">{{ $primaryAction['label'] }}</a>
            @endif
        </div>
    </div>
</div>
