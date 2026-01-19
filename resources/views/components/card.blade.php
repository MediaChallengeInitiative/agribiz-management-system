@props([
    'padding' => 'p-6',
    'shadow' => 'shadow-sm hover:shadow-md',
    'rounded' => 'rounded-2xl',
    'background' => 'bg-white dark:bg-slate-900',
    'border' => 'border border-slate-200 dark:border-slate-700',
    'transition' => 'transition-all duration-200 ease-in-out',
    'hover' => false,
    'className' => ''
])

@php
    $classes = collect([
        $background,
        $rounded,
        $shadow,
        $border,
        $transition,
        $padding,
        $hover ? 'hover:scale-[1.01]' : '',
        $className
    ])->filter()->implode(' ');
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>