@props([
    'label' => '',
    'name' => '',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'min' => null,
    'max' => null,
    'step' => null,
    'accept' => null,
    'multiple' => false,
    'autocomplete' => null,
    'help' => '',
    'error' => '',
    'id' => null
])

@php
    $inputId = $id ?? $name ?? uniqid('input_');
    $hasError = !empty($error) || $errors->has($name);
    $errorMessage = $error ?: ($errors->has($name) ? $errors->first($name) : '');
@endphp

<div class="space-y-1">
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-gray-700">
            {{ $label }}
            @if($required)
                <span class="text-danger-500" aria-label="required">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <input
            type="{{ $type }}"
            id="{{ $inputId }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            @if($required) required @endif
            @if($disabled) disabled @endif
            @if($readonly) readonly @endif
            @if($min !== null) min="{{ $min }}" @endif
            @if($max !== null) max="{{ $max }}" @endif
            @if($step !== null) step="{{ $step }}" @endif
            @if($accept) accept="{{ $accept }}" @endif
            @if($multiple) multiple @endif
            @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @class([
                'block w-full rounded-md border-0 py-1.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6 transition-colors',
                'ring-gray-300 focus:ring-primary-600' => !$hasError,
                'ring-danger-300 focus:ring-danger-500 text-danger-900 placeholder:text-danger-300' => $hasError,
                'opacity-50 cursor-not-allowed' => $disabled,
                'bg-gray-50' => $readonly
            ])
            @if($hasError) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @endif
            @if($help) aria-describedby="{{ $inputId }}-description" @endif
            {{ $attributes }}
        />

        @if($hasError)
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-danger-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                </svg>
            </div>
        @endif
    </div>

    @if($help && !$hasError)
        <p id="{{ $inputId }}-description" class="text-sm text-gray-500">{{ $help }}</p>
    @endif

    @if($hasError)
        <p id="{{ $inputId }}-error" class="text-sm text-danger-600" role="alert" aria-live="polite">
            {{ $errorMessage }}
        </p>
    @endif
</div>