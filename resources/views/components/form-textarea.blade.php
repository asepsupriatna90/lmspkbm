@props([
    'name',
    'label' => null,
    'value' => null,
    'rows' => 4,
])

<div class="mb-3">
    @if($label)
        <label for="{{ $name }}" class="form-label small">{{ $label }}</label>
    @endif
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" {{ $attributes->merge(['class' => 'form-control']) }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
