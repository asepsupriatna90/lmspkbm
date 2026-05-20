{{-- Form Input Component --}}
@props([
    'type' => 'text',
    'label' => null,
    'placeholder' => null,
    'help' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'size' => 'md',
    'icon' => null,
    'iconPosition' => 'left',
    'options' => [],
    'multiple' => false,
    'rows' => 3,
    'class' => ''
])

@php
    $inputId = $attributes->get('id', 'input-' . uniqid());

    $inputClasses = 'form-control ' . ($error ? 'is-invalid' : '') . ' ' . $class;

    $hasError = $error || ($attributes->has('name') && $errors->has($attributes->get('name')));
    $errorMessage = $error ?: ($attributes->has('name') ? $errors->first($attributes->get('name')) : null);
@endphp

    <div class="mb-3">
    {{-- Label --}}
    @if($label)
        <label for="{{ $inputId }}" class="form-label small mb-1">
            {{ $label }}
            @if($required)
                <span class="text-danger ms-1">*</span>
            @endif
        </label>
    @endif

    {{-- Input Group --}}
    <div>
        {{-- Icon --}}
        @if($icon)
            <div class="input-group">
                @if($iconPosition === 'left')
                    <span class="input-group-text"><i class="{{ $icon }}"></i></span>
                @endif
        @endif

        {{-- Input --}}
        @if($type === 'textarea')
            <textarea
                id="{{ $inputId }}"
                {{ $attributes->merge([
                    'class' => $inputClasses,
                    'placeholder' => $placeholder,
                    'rows' => $rows,
                    'disabled' => $disabled,
                    'readonly' => $readonly
                ]) }}
            >{{ $slot }}</textarea>
        @elseif($type === 'select')
            <select
                id="{{ $inputId }}"
                {{ $attributes->merge([
                    'class' => $inputClasses,
                    'disabled' => $disabled,
                    'multiple' => $multiple
                ]) }}
            >
                @if($placeholder && !$multiple)
                    <option value="" disabled selected>{{ $placeholder }}</option>
                @endif
                @foreach($options as $value => $text)
                    @if(is_array($text))
                        <optgroup label="{{ $value }}">
                            @foreach($text as $subValue => $subText)
                                <option value="{{ $subValue }}" {{ old($attributes->get('name')) == $subValue ? 'selected' : '' }}>
                                    {{ $subText }}
                                </option>
                            @endforeach
                        </optgroup>
                    @else
                        <option value="{{ $value }}" {{ old($attributes->get('name')) == $value ? 'selected' : '' }}>
                            {{ $text }}
                        </option>
                    @endif
                @endforeach
                {{ $slot }}
            </select>
        @else
            <input
                id="{{ $inputId }}"
                type="{{ $type }}"
                {{ $attributes->merge([
                    'class' => $inputClasses,
                    'placeholder' => $placeholder,
                    'disabled' => $disabled,
                    'readonly' => $readonly
                ]) }}
            />
        @endif

        @if($icon)
                @if($iconPosition === 'right')
                    <span class="input-group-text"><i class="{{ $icon }}"></i></span>
                @endif
            </div>
        @endif
    </div>

    {{-- Help Text --}}
    @if($help && !$hasError)
        <p class="mt-1 small text-muted">{{ $help }}</p>
    @endif

    {{-- Error Message --}}
    @if($hasError)
        <p class="mt-1 small text-danger d-flex align-items-center">
            <i class="fas fa-exclamation-circle me-1"></i>
            {{ $errorMessage }}
        </p>
    @endif
</div>
