@props([
    'title',
    'subtitle' => null,
    'contentClass' => 'card',
])

<div class="mb-4">
    <section class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0">{{ $title }}</h1>
            @if($subtitle)
                <p class="small text-muted mb-0">{{ $subtitle }}</p>
            @endif
        </div>

        @isset($headerActions)
            <div class="mt-3 mt-lg-0">
                {{ $headerActions }}
            </div>
        @endisset
    </section>

    @isset($filters)
        <section class="card mb-3 p-3">
            {{ $filters }}
        </section>
    @endisset

    <section class="{{ $contentClass }} p-3">
        {{ $slot }}
    </section>

    @isset($actionButtons)
        <section class="card mt-3 p-3">
            <div>
                {{ $actionButtons }}
            </div>
        </section>
    @endisset

    @isset($modals)
        {{ $modals }}
    @endisset
</div>
