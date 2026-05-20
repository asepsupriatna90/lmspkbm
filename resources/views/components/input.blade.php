@props(['type' => 'text', 'name' => null, 'value' => null, 'placeholder' => '', 'label' => null])

<div class="mb-3">
    @if($label)
        <label class="form-label small">{{ $label }}</label>
    @endif
    <input
        {{ $attributes->merge(['class' => 'form-control']) }}
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
    />
</div>
