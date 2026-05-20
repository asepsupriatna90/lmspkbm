{{-- ================================================================
    FORM SELECT COMPONENT — Unified Select Dropdown
    
    Usage:
    <x-form-select 
        name="role" 
        label="Peran"
        :options="['admin' => 'Administrator', 'user' => 'Pengguna']"
        required
    />
    ================================================================ --}}

@props([
    'name',
    'label' => null,
    'options' => [],
    'value' => null,
    'placeholder' => 'Pilih opsi...',
    'required' => false,
    'disabled' => false,
    'multiple' => false,
    'hint' => null,
    'error' => null,
    'class' => '',
])

@php
    $hasError = $error || $errors->has($name);
    $errorMessage = $error ?? ($errors->first($name) ?? '');
    $selectedValue = $value ?? old($name);
@endphp

<div class="mb-4">
    @if($label)
        <label for="{{ $name }}" class="form-label small text-secondary mb-1">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <select
        name="{{ $name }}{{ $multiple ? '[]' : '' }}"
        id="{{ $name }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $multiple ? 'multiple' : '' }}
        {{ $attributes->merge([
            'class' => 'form-select ' . ($hasError ? 'is-invalid' : '') . ' ' . $class,
            'disabled' => $disabled ? 'disabled' : null,
        ]) }}
    >
        @unless($multiple)
            <option value="">{{ $placeholder }}</option>
        @endunless

        @foreach($options as $optionValue => $optionLabel)
            <option 
                value="{{ $optionValue }}"
                {{ is_array($selectedValue) ? (in_array($optionValue, $selectedValue) ? 'selected' : '') : ($selectedValue === $optionValue ? 'selected' : '') }}
            >
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>

    @if($hint)
        <div class="form-text small text-muted">{{ $hint }}</div>
    @endif

    @if($hasError)
        <div class="invalid-feedback d-block">{{ $errorMessage }}</div>
    @endif
</div>
