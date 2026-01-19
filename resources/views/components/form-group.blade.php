@props([
    'label' => null,
    'name' => null,
    'required' => false,
    'error' => null,
    'description' => null,
    'inline' => false
])

@php
    $errorMessage = $error ?? ($name ? $errors->first($name) : null);
    $hasError = !empty($errorMessage);
    $fieldId = $name ? 'field-' . $name : 'field-' . uniqid();
@endphp

<div {{ $attributes->merge(['class' => $inline ? 'flex items-start space-x-3' : 'space-y-1.5']) }}>
    @if($label)
        <label 
            for="{{ $fieldId }}" 
            class="{{ $inline ? 'pt-2 text-sm font-medium text-slate-700 dark:text-slate-300 min-w-0 flex-1' : 'block text-sm font-semibold text-slate-700 dark:text-slate-300' }}"
        >
            {{ $label }}
            @if($required)
                <span class="text-red-500 ml-1">*</span>
            @endif
        </label>
    @endif

    <div class="{{ $inline ? 'flex-2' : '' }}">
        <div class="relative">
            {{ $slot }}
        </div>

        @if($description)
            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                {{ $description }}
            </p>
        @endif

        @if($hasError)
            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400 flex items-center">
                <i class="fas fa-exclamation-circle mr-1.5"></i>
                {{ $errorMessage }}
            </p>
        @endif
    </div>
</div>