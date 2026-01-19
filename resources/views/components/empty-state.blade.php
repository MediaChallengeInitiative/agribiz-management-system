@props([
    'title' => 'No data found',
    'description' => null,
    'icon' => 'fas fa-inbox',
    'action' => null,
    'actionLabel' => 'Get started',
    'actionUrl' => '#',
    'size' => 'md', // sm, md, lg
    'illustration' => null
])

@php
    $sizeClasses = [
        'sm' => [
            'container' => 'py-8',
            'icon' => 'h-8 w-8 text-2xl',
            'title' => 'text-sm font-medium',
            'description' => 'text-xs',
            'action' => 'px-3 py-1.5 text-sm'
        ],
        'md' => [
            'container' => 'py-12',
            'icon' => 'h-12 w-12 text-4xl',
            'title' => 'text-lg font-semibold',
            'description' => 'text-sm',
            'action' => 'px-4 py-2 text-sm'
        ],
        'lg' => [
            'container' => 'py-16',
            'icon' => 'h-16 w-16 text-5xl',
            'title' => 'text-xl font-bold',
            'description' => 'text-base',
            'action' => 'px-6 py-3 text-base'
        ]
    ];

    $currentSize = $sizeClasses[$size] ?? $sizeClasses['md'];
@endphp

<div {{ $attributes->merge(['class' => 'text-center ' . $currentSize['container']]) }}>
    @if($illustration)
        <!-- Custom Illustration -->
        <div class="mx-auto mb-6">
            {!! $illustration !!}
        </div>
    @else
        <!-- Icon -->
        <div class="mx-auto {{ $currentSize['icon'] }} rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 flex items-center justify-center mb-6">
            <i class="{{ $icon }}"></i>
        </div>
    @endif

    <!-- Title -->
    <h3 class="{{ $currentSize['title'] }} text-slate-900 dark:text-slate-100 mb-2">
        {{ $title }}
    </h3>

    <!-- Description -->
    @if($description)
        <p class="{{ $currentSize['description'] }} text-slate-500 dark:text-slate-400 max-w-md mx-auto mb-6">
            {{ $description }}
        </p>
    @endif

    <!-- Action -->
    @if($action)
        <div class="flex justify-center">
            {{ $action }}
        </div>
    @elseif($actionLabel && $actionUrl)
        <div class="flex justify-center">
            <a 
                href="{{ $actionUrl }}"
                class="inline-flex items-center {{ $currentSize['action'] }} font-medium text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 rounded-xl shadow-sm transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800"
            >
                <i class="fas fa-plus mr-2"></i>
                {{ $actionLabel }}
            </a>
        </div>
    @endif

    <!-- Additional Slot Content -->
    @if($slot->isNotEmpty())
        <div class="mt-6">
            {{ $slot }}
        </div>
    @endif
</div>