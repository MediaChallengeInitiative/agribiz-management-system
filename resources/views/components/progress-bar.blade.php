@props([
    'value' => 0,
    'max' => 100,
    'size' => 'md', // sm, md, lg
    'color' => 'indigo', // indigo, emerald, blue, amber, red, etc.
    'showLabel' => true,
    'showPercentage' => true,
    'label' => null,
    'animated' => true,
    'striped' => false
])

@php
    $percentage = $max > 0 ? min(100, ($value / $max) * 100) : 0;
    
    $sizeClasses = [
        'sm' => 'h-1.5',
        'md' => 'h-2.5',
        'lg' => 'h-4'
    ][$size] ?? 'h-2.5';
    
    $colorClasses = [
        'indigo' => 'bg-indigo-600 dark:bg-indigo-500',
        'emerald' => 'bg-emerald-600 dark:bg-emerald-500',
        'blue' => 'bg-blue-600 dark:bg-blue-500',
        'amber' => 'bg-amber-500 dark:bg-amber-400',
        'red' => 'bg-red-600 dark:bg-red-500',
        'purple' => 'bg-purple-600 dark:bg-purple-500',
        'pink' => 'bg-pink-600 dark:bg-pink-500',
        'teal' => 'bg-teal-600 dark:bg-teal-500'
    ][$color] ?? 'bg-indigo-600 dark:bg-indigo-500';
    
    $progressClasses = collect([
        $sizeClasses,
        $colorClasses,
        'transition-all duration-500 ease-out',
        'rounded-full',
        $animated ? 'bg-gradient-to-r' : '',
        $striped ? 'bg-stripes' : ''
    ])->filter()->implode(' ');
@endphp

<div {{ $attributes->merge(['class' => 'w-full']) }}>
    @if($showLabel || $label)
        <div class="flex justify-between items-center mb-2">
            @if($label)
                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">
                    {{ $label }}
                </span>
            @else
                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">
                    Progress
                </span>
            @endif
            
            @if($showPercentage)
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    {{ round($percentage) }}%
                </span>
            @endif
        </div>
    @endif

    <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full {{ $sizeClasses }} overflow-hidden">
        <div 
            class="{{ $progressClasses }} h-full relative overflow-hidden"
            style="width: {{ $percentage }}%"
            x-data="{ 
                animateWidth: false,
                percentage: {{ $percentage }}
            }"
            x-init="
                setTimeout(() => animateWidth = true, 100);
                $watch('percentage', value => {
                    $el.style.width = value + '%';
                })
            "
        >
            @if($animated && $striped)
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent transform -skew-x-12 animate-pulse"></div>
            @endif
            
            @if($animated)
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent transform -skew-x-12 animate-shimmer"></div>
            @endif
        </div>
    </div>

    @if($slot->isNotEmpty())
        <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">
            {{ $slot }}
        </div>
    @endif
</div>

@once
    @push('styles')
        <style>
            .bg-stripes {
                background-image: repeating-linear-gradient(
                    45deg,
                    transparent,
                    transparent 10px,
                    rgba(255, 255, 255, 0.1) 10px,
                    rgba(255, 255, 255, 0.1) 20px
                );
                animation: stripes 1s linear infinite;
            }
            
            @keyframes stripes {
                0% {
                    background-position: 0 0;
                }
                100% {
                    background-position: 40px 0;
                }
            }
            
            @keyframes shimmer {
                0% {
                    transform: translateX(-100%) skewX(-12deg);
                }
                100% {
                    transform: translateX(100%) skewX(-12deg);
                }
            }
            
            .animate-shimmer {
                animation: shimmer 2s ease-in-out infinite;
            }
        </style>
    @endpush
@endonce