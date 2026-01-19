@props([
    'name' => null,
    'value' => '1',
    'checked' => false,
    'label' => null,
    'description' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'size' => 'md', // sm, md, lg
    'color' => 'indigo' // indigo, emerald, blue, etc.
])

@php
    $errorMessage = $error ?? ($name ? $errors->first($name) : null);
    $hasError = !empty($errorMessage);
    
    $sizeClasses = [
        'sm' => 'h-4 w-4',
        'md' => 'h-5 w-5',
        'lg' => 'h-6 w-6'
    ][$size] ?? 'h-5 w-5';
    
    $colorClasses = [
        'indigo' => 'text-indigo-600 dark:text-indigo-400 focus:ring-indigo-500 dark:focus:ring-indigo-400',
        'emerald' => 'text-emerald-600 dark:text-emerald-400 focus:ring-emerald-500 dark:focus:ring-emerald-400',
        'blue' => 'text-blue-600 dark:text-blue-400 focus:ring-blue-500 dark:focus:ring-blue-400',
        'red' => 'text-red-600 dark:text-red-400 focus:ring-red-500 dark:focus:ring-red-400',
        'amber' => 'text-amber-600 dark:text-amber-400 focus:ring-amber-500 dark:focus:ring-amber-400'
    ][$color] ?? 'text-indigo-600 dark:text-indigo-400 focus:ring-indigo-500 dark:focus:ring-indigo-400';
    
    $checkboxClasses = collect([
        $sizeClasses,
        $colorClasses,
        'rounded border-slate-300 dark:border-slate-600',
        'bg-white dark:bg-slate-800',
        'shadow-sm transition-all duration-200',
        'focus:ring-2 focus:ring-offset-0',
        'disabled:bg-slate-50 dark:disabled:bg-slate-900/50',
        'disabled:border-slate-200 dark:disabled:border-slate-700',
        'disabled:text-slate-400 dark:disabled:text-slate-500',
        $hasError 
            ? 'border-red-300 dark:border-red-600 focus:border-red-500 dark:focus:border-red-400'
            : ''
    ])->filter()->implode(' ');

    $fieldId = $name ? 'field-' . $name : 'field-' . uniqid();
@endphp

<div {{ $attributes->merge(['class' => 'relative flex items-start']) }}>
    <div class="flex h-6 items-center">
        <input
            type="checkbox"
            id="{{ $fieldId }}"
            name="{{ $name }}"
            value="{{ $value }}"
            {{ $checked ? 'checked' : '' }}
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            class="{{ $checkboxClasses }}"
        >
    </div>
    
    @if($label || $description)
        <div class="ml-3 text-sm leading-6">
            @if($label)
                <label 
                    for="{{ $fieldId }}" 
                    class="font-medium text-slate-900 dark:text-slate-100 cursor-pointer {{ $disabled ? 'opacity-50' : '' }}"
                >
                    {{ $label }}
                    @if($required)
                        <span class="text-red-500 ml-1">*</span>
                    @endif
                </label>
            @endif
            
            @if($description)
                <p class="text-slate-600 dark:text-slate-400 {{ $disabled ? 'opacity-50' : '' }}">
                    {{ $description }}
                </p>
            @endif
            
            @if($hasError)
                <p class="mt-1 text-xs text-red-600 dark:text-red-400 flex items-center">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    {{ $errorMessage }}
                </p>
            @endif
        </div>
    @endif
</div>