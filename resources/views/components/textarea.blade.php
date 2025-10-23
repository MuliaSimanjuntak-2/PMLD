@props([
    'label' => '',
    'name' => '',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'rows' => 4,
    'cols' => null,
    'maxlength' => null,
    'help' => '',
    'error' => '',
    'id' => null
])

@php
    $textareaId = $id ?? $name ?? uniqid('textarea_');
    $hasError = !empty($error) || $errors->has($name);
    $errorMessage = $error ?: ($errors->has($name) ? $errors->first($name) : '');
@endphp

<div class="space-y-1">
    @if($label)
        <label for="{{ $textareaId }}" class="block text-sm font-medium text-gray-700">
            {{ $label }}
            @if($required)
                <span class="text-danger-500" aria-label="required">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <textarea
            id="{{ $textareaId }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            rows="{{ $rows }}"
            @if($cols) cols="{{ $cols }}" @endif
            @if($maxlength) maxlength="{{ $maxlength }}" @endif
            @if($required) required @endif
            @if($disabled) disabled @endif
            @if($readonly) readonly @endif
            @class([
                'block w-full rounded-md border-0 py-1.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6 transition-colors resize-vertical',
                'ring-gray-300 focus:ring-primary-600' => !$hasError,
                'ring-danger-300 focus:ring-danger-500 text-danger-900 placeholder:text-danger-300' => $hasError,
                'opacity-50 cursor-not-allowed' => $disabled,
                'bg-gray-50' => $readonly
            ])
            @if($hasError) aria-invalid="true" aria-describedby="{{ $textareaId }}-error" @endif
            @if($help) aria-describedby="{{ $textareaId }}-description" @endif
            {{ $attributes }}
        >{{ old($name, $value) }}</textarea>

        @if($hasError)
            <div class="absolute top-2 right-2 pointer-events-none">
                <svg class="h-5 w-5 text-danger-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                </svg>
            </div>
        @endif
    </div>

    @if($help && !$hasError)
        <p id="{{ $textareaId }}-description" class="text-sm text-gray-500">{{ $help }}</p>
    @endif

    @if($hasError)
        <p id="{{ $textareaId }}-error" class="text-sm text-danger-600" role="alert" aria-live="polite">
            {{ $errorMessage }}
        </p>
    @endif
</div>