@props([
    'label' => null,
    'error' => null,
    'help' => null,
    'required' => false,
    'type' => 'text',
    'placeholder' => null,
    'icon' => null,
    'iconPosition' => 'left',
    'size' => 'md'
])

@php
    $sizes = [
        'sm' => 'px-3 py-2 text-sm rounded-xl',
        'md' => 'px-4 py-3 text-sm rounded-xl',
        'lg' => 'px-4 py-4 text-base rounded-xl'
    ];

    $inputClasses = collect([
        'block w-full border-0 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100',
        'ring-1 ring-inset ring-slate-300 dark:ring-slate-600',
        'placeholder:text-slate-400 dark:placeholder:text-slate-500',
        'focus:ring-2 focus:ring-inset focus:ring-indigo-500 dark:focus:ring-indigo-400',
        'transition-colors duration-200 ease-in-out',
        $sizes[$size] ?? $sizes['md'],
        $error ? 'ring-red-500 dark:ring-red-400 focus:ring-red-500' : '',
        $icon ? ($iconPosition === 'left' ? 'pl-10' : 'pr-10') : ''
    ])->filter()->implode(' ');

    $iconClasses = 'absolute inset-y-0 flex items-center pointer-events-none z-10 text-slate-400 dark:text-slate-500';
    $iconPositionClasses = $iconPosition === 'left' ? 'left-0 pl-3' : 'right-0 pr-3';
@endphp

<div class="w-full">
    @if($label)
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
            {{ $label }}
            @if($required)
                <span class="text-red-500 dark:text-red-400">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        @if($icon)
            <div class="{{ $iconClasses }} {{ $iconPositionClasses }}">
                <i class="{{ $icon }} h-5 w-5"></i>
            </div>
        @endif

        <input 
            type="{{ $type }}"
            placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => $inputClasses]) }}
            {{ $required ? 'required' : '' }}
        >
    </div>

    @if($error)
        <p class="mt-2 text-sm text-red-600 dark:text-red-400">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ $error }}
        </p>
    @endif

    @if($help && !$error)
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
            {{ $help }}
        </p>
    @endif
</div>