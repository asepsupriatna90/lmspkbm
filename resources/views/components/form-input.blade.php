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

    $baseClasses = 'block w-full transition-all duration-200 focus:outline-none focus:ring-2 disabled:opacity-50 disabled:cursor-not-allowed';

    $sizeClasses = [
        'sm' => 'px-3 py-2 text-sm rounded-md',
        'md' => 'px-4 py-2 text-sm rounded-md',
        'lg' => 'px-4 py-3 text-base rounded-lg'
    ];

    $inputClasses = collect([
        $baseClasses,
        $sizeClasses[$size] ?? $sizeClasses['md'],
        $error ? 'border-red-300 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500',
        $icon ? 'pl-10' : '',
        $class
    ])->filter()->implode(' ');

    $hasError = $error || ($attributes->has('name') && $errors->has($attributes->get('name')));
    $errorMessage = $error ?: ($attributes->has('name') ? $errors->first($attributes->get('name')) : null);
@endphp

<div class="mb-4">
    {{-- Label --}}
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-gray-700 mb-2">
            {{ $label }}
            @if($required)
                <span class="text-red-500 ml-1">*</span>
            @endif
        </label>
    @endif

    {{-- Input Group --}}
    <div class="relative">
        {{-- Icon --}}
        @if($icon)
            <div class="absolute inset-y-0 {{ $iconPosition === 'left' ? 'left-0 pl-3' : 'right-0 pr-3' }} flex items-center pointer-events-none">
                <i class="{{ $icon }} text-gray-400"></i>
            </div>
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
    </div>

    {{-- Help Text --}}
    @if($help && !$hasError)
        <p class="mt-1 text-sm text-gray-500">{{ $help }}</p>
    @endif

    {{-- Error Message --}}
    @if($hasError)
        <p class="mt-1 text-sm text-red-600 flex items-center">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ $errorMessage }}
        </p>
    @endif
</div>
