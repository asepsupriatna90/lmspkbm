@props([
    'value' => 0,
    'max' => 100,
    'showLabel' => true,
])

@php
    $percent = $max > 0 ? max(0, min(100, (int) round(($value / $max) * 100))) : 0;
@endphp

<div>
    <div class="progress" style="height:0.6rem;">
        <div class="progress-bar" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
    @if($showLabel)
        <p class="mt-1 small text-muted">{{ $value }} / {{ $max }} ({{ $percent }}%)</p>
    @endif
</div>
