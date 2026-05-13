@props([
    'title',
    'subtitle' => null,
    'contentClass' => 'rounded-xl border border-gray-200 bg-white shadow-sm',
])

<div class="space-y-6">
    <section class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $title }}</h1>
            @if($subtitle)
                <p class="mt-1 text-sm text-gray-600">{{ $subtitle }}</p>
            @endif
        </div>

        @isset($headerActions)
            <div class="flex flex-wrap items-center gap-2">
                {{ $headerActions }}
            </div>
        @endisset
    </section>

    @isset($filters)
        <section class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            {{ $filters }}
        </section>
    @endisset

    <section class="{{ $contentClass }}">
        {{ $slot }}
    </section>

    @isset($actionButtons)
        <section class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="flex flex-wrap items-center gap-2">
                {{ $actionButtons }}
            </div>
        </section>
    @endisset

    @isset($modals)
        {{ $modals }}
    @endisset
</div>
