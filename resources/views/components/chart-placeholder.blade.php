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

<div class="bg-white rounded-lg shadow p-6 {{ $class }}">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
            @if(!empty($seriesLabel))
                <p class="text-sm text-gray-500 mt-1">{{ $seriesLabel }}</p>
            @endif
        </div>
        <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
            <i class="fas {{ $icon }}"></i>
        </span>
    </div>

    @if(!empty($labels) && !empty($values))
        @php
            $maxValue = $max ?: max($values);
            $maxValue = $maxValue > 0 ? $maxValue : 1;
        @endphp
        <div class="h-64 flex items-end gap-3 bg-gray-50 rounded-lg border border-gray-200 p-4">
            @foreach($labels as $index => $label)
                @php
                    $value = $values[$index] ?? 0;
                    $height = round(($value / $maxValue) * 100);
                    $height = $height < 8 && $value > 0 ? 8 : $height;
                @endphp
                <div class="flex-1 flex flex-col items-center justify-end h-full min-w-0">
                    <div class="text-xs font-semibold text-gray-700 mb-2">{{ $value }}</div>
                    <div class="w-full max-w-[30px] bg-blue-100 rounded-t-lg overflow-hidden flex items-end" style="height: 180px;" x-data="{ barHeight: {{ $height }} }">
                        <div class="w-full bg-blue-600 rounded-t-lg transition-all" x-bind:style="'height: ' + barHeight + '%' "></div>
                    </div>
                    <div class="mt-2 text-[11px] text-gray-500 text-center leading-tight">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    @else
        <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
            <div class="text-center">
                <i class="fas {{ $icon }} text-4xl text-gray-400 mb-2"></i>
                <p class="text-gray-500">{{ $placeholder }}</p>
            </div>
        </div>
    @endif
</div>