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
    
    $sizes = [
        'sm' => [
            'toggle' => 'h-4 w-7',
            'thumb' => 'h-3 w-3',
            'translate' => 'translate-x-3'
        ],
        'md' => [
            'toggle' => 'h-6 w-11',
            'thumb' => 'h-5 w-5',
            'translate' => 'translate-x-5'
        ],
        'lg' => [
            'toggle' => 'h-8 w-14',
            'thumb' => 'h-7 w-7',
            'translate' => 'translate-x-6'
        ]
    ];
    
    $sizeConfig = $sizes[$size] ?? $sizes['md'];
    
    $colors = [
        'indigo' => 'bg-indigo-600 dark:bg-indigo-500',
        'emerald' => 'bg-emerald-600 dark:bg-emerald-500',
        'blue' => 'bg-blue-600 dark:bg-blue-500',
        'red' => 'bg-red-600 dark:bg-red-500',
        'amber' => 'bg-amber-600 dark:bg-amber-500'
    ];
    
    $checkedColor = $colors[$color] ?? $colors['indigo'];
    
    $fieldId = $name ? 'field-' . $name : 'field-' . uniqid();
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center justify-between']) }}>
    @if($label || $description)
        <div class="flex flex-col">
            @if($label)
                <label 
                    for="{{ $fieldId }}" 
                    class="text-sm font-medium text-slate-900 dark:text-slate-100 cursor-pointer {{ $disabled ? 'opacity-50' : '' }}"
                >
                    {{ $label }}
                    @if($required)
                        <span class="text-red-500 ml-1">*</span>
                    @endif
                </label>
            @endif
            
            @if($description)
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5 {{ $disabled ? 'opacity-50' : '' }}">
                    {{ $description }}
                </p>
            @endif
            
            @if($hasError)
                <p class="text-xs text-red-600 dark:text-red-400 flex items-center mt-1">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    {{ $errorMessage }}
                </p>
            @endif
        </div>
    @endif
    
    <div class="ml-auto">
        <label 
            class="relative inline-flex cursor-pointer {{ $disabled ? 'opacity-50 cursor-not-allowed' : '' }}"
            x-data="{ 
                checked: {{ $checked ? 'true' : 'false' }},
                toggle() {
                    if (!{{ $disabled ? 'true' : 'false' }}) {
                        this.checked = !this.checked;
                        this.$refs.input.checked = this.checked;
                        this.$refs.input.dispatchEvent(new Event('change'));
                    }
                }
            }"
        >
            <input
                type="checkbox"
                id="{{ $fieldId }}"
                name="{{ $name }}"
                value="{{ $value }}"
                {{ $checked ? 'checked' : '' }}
                {{ $required ? 'required' : '' }}
                {{ $disabled ? 'disabled' : '' }}
                x-ref="input"
                class="sr-only"
                @change="checked = $event.target.checked"
            >
            
            <!-- Toggle background -->
            <div 
                @click="toggle()"
                class="{{ $sizeConfig['toggle'] }} rounded-full shadow-sm transition-colors duration-200 ease-in-out focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2"
                :class="checked 
                    ? '{{ $checkedColor }}' 
                    : 'bg-slate-200 dark:bg-slate-700'"
            >
                <!-- Toggle thumb -->
                <span 
                    class="{{ $sizeConfig['thumb'] }} bg-white dark:bg-slate-100 rounded-full shadow transform ring-0 transition-transform duration-200 ease-in-out inline-block"
                    :class="checked ? '{{ $sizeConfig['translate'] }}' : 'translate-x-0'"
                ></span>
            </div>
        </label>
    </div>
</div>