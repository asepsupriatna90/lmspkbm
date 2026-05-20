@props([
    'label' => '',
    'value' => '0',
    'hint' => null,
])

<div class="card p-3 shadow-sm">
    <div class="card-body p-2">
        <p class="text-uppercase small text-muted mb-1">{{ $label }}</p>
        <p class="h4 mb-1">{{ $value }}</p>
        @if($hint)
            <p class="small text-muted mb-0">{{ $hint }}</p>
        @endif
    </div>
</div>
