{{-- ================================================================
    EMPTY STATE COMPONENT — Actionable Empty Content
    
    Usage:
    <x-empty-state 
        icon="fas fa-inbox" 
        title="Tidak ada data"
        message="Mulai dengan membuat item baru."
    >
        <x-button variant="primary" href="{{ route('create') }}">
            <i class="fas fa-plus me-2"></i>Buat Baru
        </x-button>
    </x-empty-state>
    ================================================================ --}}

@props([
    'icon' => 'fas fa-inbox',
    'title' => 'Tidak ada data',
    'message' => null,
    'size' => 'md',              // sm|md|lg
    'class' => '',
])

@php
    $sizeMap = ['sm' => 'fs-4','md' => 'fs-2','lg' => 'display-6'];
    $iconClass = $sizeMap[$size] ?? $sizeMap['md'];
@endphp

<div {{ $attributes->merge(['class' => "text-center py-5 px-3 {$class}"]) }}>
    <div class="mx-auto mb-3 text-muted {{$iconClass}}">
        <i class="{{ $icon }}"></i>
    </div>

    <h3 class="h5 fw-semibold mb-2">{{ $title }}</h3>

    @if($message)
        <p class="small text-muted mb-3">{{ $message }}</p>
    @endif

    @if($slot->isNotEmpty())
        <div class="d-flex justify-content-center gap-2">{{ $slot }}</div>
    @endif
</div>
