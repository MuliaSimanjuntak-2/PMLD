@props([
    'label' => '',
    'name' => '',
    'options' => [],
    'selected' => [],
    'required' => false,
    'disabled' => false,
    'help' => '',
    'error' => '',
    'id' => null,
    'layout' => 'vertical' // 'vertical' or 'horizontal'
])

@php
    $groupId = $id ?? $name ?? uniqid('checkbox_group_');
    $hasError = !empty($error) || $errors->has($name);
    $errorMessage = $error ?: ($errors->has($name) ? $errors->first($name) : '');
    $selectedValues = old($name, $selected);
    if (!is_array($selectedValues)) {
        $selectedValues = (array) $selectedValues;
    }
@endphp

<fieldset class="space-y-1" @if($disabled) disabled @endif>
    @if($label)
        <legend class="text-sm font-medium text-gray-700">
            {{ $label }}
            @if($required)
                <span class="text-danger-500" aria-label="required">*</span>
            @endif
        </legend>
    @endif

    <div @class([
        'space-y-2' => $layout === 'vertical',
        'flex flex-wrap gap-4' => $layout === 'horizontal'
    ])>
        @foreach($options as $value => $optionLabel)
            @php
                $checkboxId = $groupId . '_' . $value;
                $isChecked = in_array($value, $selectedValues);
            @endphp
            
            <div class="relative flex items-start">
                <div class="flex items-center h-5">
                    <input
                        id="{{ $checkboxId }}"
                        name="{{ $name }}[]"
                        type="checkbox"
                        value="{{ $value }}"
                        @if($isChecked) checked @endif
                        @if($required && empty($selectedValues)) required @endif
                        @if($disabled) disabled @endif
                        @class([
                            'h-4 w-4 rounded border-gray-300 focus:ring-2 focus:ring-offset-2 transition-colors',
                            'text-primary-600 focus:ring-primary-500' => !$hasError,
                            'text-danger-600 border-danger-300 focus:ring-danger-500' => $hasError,
                            'opacity-50 cursor-not-allowed' => $disabled
                        ])
                        @if($hasError) aria-invalid="true" aria-describedby="{{ $groupId }}-error" @endif
                        {{ $attributes }}
                    />
                </div>
                <div class="ml-3 text-sm">
                    <label for="{{ $checkboxId }}" @class([
                        'font-medium',
                        'text-gray-700' => !$hasError,
                        'text-danger-700' => $hasError,
                        'opacity-50 cursor-not-allowed' => $disabled
                    ])>
                        {{ $optionLabel }}
                    </label>
                </div>
            </div>
        @endforeach
    </div>

    @if($help && !$hasError)
        <p id="{{ $groupId }}-description" class="text-sm text-gray-500">{{ $help }}</p>
    @endif

    @if($hasError)
        <p id="{{ $groupId }}-error" class="text-sm text-danger-600" role="alert" aria-live="polite">
            {{ $errorMessage }}
        </p>
    @endif
</fieldset>