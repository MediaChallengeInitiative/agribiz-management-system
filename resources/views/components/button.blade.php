@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'disabled' => false,
    'loading' => false,
    'icon' => null,
    'iconPosition' => 'left'
])

@php
    $variants = [
        'primary' => 'bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-500 text-white shadow-sm',
        'secondary' => 'bg-slate-600 hover:bg-slate-700 focus:ring-slate-500 text-white shadow-sm',
        'success' => 'bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500 text-white shadow-sm',
        'danger' => 'bg-red-600 hover:bg-red-700 focus:ring-red-500 text-white shadow-sm',
        'warning' => 'bg-amber-600 hover:bg-amber-700 focus:ring-amber-500 text-white shadow-sm',
        'ghost' => 'bg-transparent hover:bg-slate-100 dark:hover:bg-slate-800 focus:ring-slate-500 text-slate-700 dark:text-slate-300 border border-slate-300 dark:border-slate-600',
        'outline' => 'bg-transparent hover:bg-indigo-50 dark:hover:bg-indigo-900/20 focus:ring-indigo-500 text-indigo-600 dark:text-indigo-400 border border-indigo-300 dark:border-indigo-600'
    ];

    $sizes = [
        'xs' => 'px-2.5 py-1.5 text-xs rounded-lg',
        'sm' => 'px-3 py-2 text-sm rounded-xl',
        'md' => 'px-4 py-2.5 text-sm rounded-xl',
        'lg' => 'px-6 py-3 text-base rounded-xl',
        'xl' => 'px-8 py-4 text-lg rounded-2xl'
    ];

    $baseClasses = 'inline-flex items-center justify-center font-medium transition-all duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-slate-800 disabled:opacity-50 disabled:cursor-not-allowed';
    
    $classes = collect([
        $baseClasses,
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
        $disabled || $loading ? 'opacity-50 cursor-not-allowed' : ''
    ])->filter()->implode(' ');
@endphp

<button 
    type="{{ $type }}" 
    {{ $attributes->merge(['class' => $classes]) }}
    {{ $disabled || $loading ? 'disabled' : '' }}
>
    @if($loading)
        <svg class="animate-spin -ml-1 mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    @elseif($icon && $iconPosition === 'left')
        <i class="{{ $icon }} mr-2"></i>
    @endif

    {{ $slot }}

    @if($icon && $iconPosition === 'right')
        <i class="{{ $icon }} ml-2"></i>
    @endif
</button>