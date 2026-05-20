{{-- ================================================================
    FORM INPUT COMPONENT — Unified Text Input Field
    
    Usage:
    <x-form-input 
        name="email" 
        label="Email" 
        type="email"
        placeholder="contoh@email.com"
        required
    />
    ================================================================ --}}

@props([
    'name',
    'label' => null,
    'type' => 'text',
    'placeholder' => null,
    'value' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'hint' => null,
    'error' => null,
    'class' => '',
])

@php
    $hasError = $error || $errors->has($name);
    $errorMessage = $error ?? ($errors->first($name) ?? '');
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

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        placeholder="{{ $placeholder }}"
        value="{{ $value ?? old($name) }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $readonly ? 'readonly' : '' }}
        {{ $attributes->merge([
            'class' => 'form-control ' . ($hasError ? 'is-invalid' : '') . ' ' . $class,
            'disabled' => $disabled ? 'disabled' : null,
        ]) }}
    />

    @if($hint)
        <div class="form-text small text-muted">{{ $hint }}</div>
    @endif

    @if($hasError)
        <div class="invalid-feedback d-block">{{ $errorMessage }}</div>
    @endif
</div>
