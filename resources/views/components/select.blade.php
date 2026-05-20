@props(['name' => null, 'options' => [], 'label' => null, 'selected' => null])

<div class="mb-3">
    @if($label)
        <label for="{{ $name }}" class="form-label small">{{ $label }}</label>
    @endif
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'form-select']) }}>
        @foreach($options as $value => $text)
            <option value="{{ $value }}" {{ (string)$value === (string)($selected ?? old($name)) ? 'selected' : '' }}>{{ $text }}</option>
        @endforeach
    </select>
</div>
