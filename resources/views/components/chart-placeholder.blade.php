{{-- Chart Placeholder Component --}}
@props([
    'title' => 'Chart Title',
    'icon' => 'fa-chart-line',
    'placeholder' => 'Chart will be implemented in Phase 4',
    'labels' => [],
    'values' => [],
    'seriesLabel' => 'Data',
    'max' => null,
    'class' => ''
])

<div class="card {{ $class }}">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h3 class="h6 mb-0">{{ $title }}</h3>
                @if(!empty($seriesLabel))
                    <p class="small text-muted mt-1 mb-0">{{ $seriesLabel }}</p>
                @endif
            </div>
            <span class="d-inline-flex align-items-center justify-content-center rounded bg-light text-primary p-2" style="width:40px;height:40px;">
                <i class="fas {{ $icon }}"></i>
            </span>
        </div>

    @if(!empty($labels) && !empty($values))
        @php
            $maxValue = $max ?: max($values);
            $maxValue = $maxValue > 0 ? $maxValue : 1;
        @endphp
        <div class="d-flex align-items-end gap-3 bg-light rounded border p-3" style="height:360px;">
            @foreach($labels as $index => $label)
                @php
                    $value = $values[$index] ?? 0;
                    $height = round(($value / $maxValue) * 100);
                    $height = $height < 8 && $value > 0 ? 8 : $height;
                @endphp
                <div class="flex-fill d-flex flex-column align-items-center justify-content-end" style="min-width:40px;">
                    <div class="small text-muted mb-2">{{ $value }}</div>
                    <div class="w-100" style="max-width:40px; height:220px; background:#e9f5ff; border-radius:8px; overflow:hidden;">
                        <div class="bg-primary" style="height: {{ $height }}%; transition:height .4s;"></div>
                    </div>
                    <div class="small text-muted mt-2 text-center">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    @else
        <div class="d-flex align-items-center justify-content-center bg-light rounded p-4" style="height:240px; border:2px dashed rgba(0,0,0,0.08);">
            <div class="text-center">
                <i class="fas {{ $icon }} display-6 text-muted mb-2"></i>
                <p class="text-muted">{{ $placeholder }}</p>
            </div>
        </div>
    @endif
    </div>
</div>