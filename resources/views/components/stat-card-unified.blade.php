{{-- ================================================================
    STAT CARD COMPONENT — Key Metrics Display
    
    Usage:
    <x-stat-card 
        title="Total Siswa" 
        value="1,234" 
        icon="fas fa-users"
        trend="+12%"
        trendUp
    />
    ================================================================ --}}

@props([
    'title' => null,
    'value' => '0',
    'unit' => null,
    'icon' => null,
    'color' => 'blue',          // blue|green|amber|red|purple
    'trend' => null,
    'trendUp' => true,
    'comparison' => null,       // "vs last month"
    'class' => '',
])

@php
    $colorMap = [
        'blue' => ['bg' => 'bg-primary', 'text' => 'text-white'],
        'green' => ['bg' => 'bg-success', 'text' => 'text-white'],
        'amber' => ['bg' => 'bg-warning', 'text' => 'text-dark'],
        'red' => ['bg' => 'bg-danger', 'text' => 'text-white'],
        'purple' => ['bg' => 'bg-secondary', 'text' => 'text-white'],
    ];
    $iconBg = $colorMap[$color] ?? $colorMap['blue'];
@endphp

<div {{ $attributes->merge(['class' => "card p-3 {$class}"]) }}>
    <div class="d-flex align-items-start justify-content-between">
        <div class="flex-grow-1">
            <p class="small text-muted mb-0">{{ $title }}</p>
            <div class="d-flex align-items-baseline gap-2">
                <p class="h4 mb-0">{{ $value }}</p>
                @if($unit)
                    <span class="small text-muted ms-2">{{ $unit }}</span>
                @endif
            </div>

            @if($trend)
                <div class="mt-2 small">
                    <i class="fas fa-{{ $trendUp ? 'arrow-up' : 'arrow-down' }} me-1 {{ $trendUp ? 'text-success' : 'text-danger' }}"></i>
                    <span class="fw-medium {{ $trendUp ? 'text-success' : 'text-danger' }}">{{ $trend }}</span>
                    @if($comparison)
                        <span class="small text-muted ms-2">{{ $comparison }}</span>
                    @endif
                </div>
            @endif
        </div>

        @if($icon)
            <div class="flex-shrink-0">
                <div class="d-flex align-items-center justify-content-center rounded {{ $iconBg['bg'] }}" style="width:48px;height:48px;">
                    <i class="{{ $icon }} {{ $iconBg['text'] }}"></i>
                </div>
            </div>
        @endif
    </div>
</div>
