@props([
    'variant' => 'default', // default, success, warning, danger, info, outline
    'size' => 'md', // xs, sm, md, lg
    'color' => null, // custom color override
    'icon' => null,
    'removable' => false,
    'pill' => false
])

@php
    $sizeClasses = [
        'xs' => 'px-2 py-0.5 text-xs',
        'sm' => 'px-2.5 py-1 text-xs',
        'md' => 'px-3 py-1.5 text-sm',
        'lg' => 'px-4 py-2 text-base'
    ][$size] ?? 'px-3 py-1.5 text-sm';
    
    $variantClasses = [
        'default' => 'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-200',
        'success' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300',
        'warning' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300',
        'danger' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
        'info' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300',
        'outline' => 'border border-slate-300 text-slate-700 dark:border-slate-600 dark:text-slate-300'
    ];
    
    // Custom color override
    if ($color) {
        $customClasses = "bg-{$color}-100 text-{$color}-800 dark:bg-{$color}-900/30 dark:text-{$color}-300";
        $variantClasses['custom'] = $customClasses;
        $variant = 'custom';
    }
    
    $classes = collect([
        'inline-flex items-center font-medium',
        $sizeClasses,
        $variantClasses[$variant] ?? $variantClasses['default'],
        $pill ? 'rounded-full' : 'rounded-lg',
        'transition-all duration-200'
    ])->filter()->implode(' ');
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <i class="{{ $icon }} {{ $size === 'xs' ? 'mr-1' : 'mr-1.5' }}"></i>
    @endif
    
    {{ $slot }}
    
    @if($removable)
        <button
            type="button"
            onclick="this.parentElement.remove()"
            class="ml-1.5 -mr-1 h-4 w-4 rounded-full hover:bg-black/10 dark:hover:bg-white/10 flex items-center justify-center transition-colors duration-200"
        >
            <i class="fas fa-times text-xs"></i>
        </button>
    @endif
</span>