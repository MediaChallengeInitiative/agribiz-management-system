@props([
    'type' => 'default', // default, card, table, list, avatar, text
    'lines' => 3,
    'width' => 'full', // full, 1/2, 1/3, 1/4, 3/4, custom
    'height' => null,
    'rounded' => 'md', // sm, md, lg, xl, full
    'animated' => true
])

@php
    $widthClasses = [
        'full' => 'w-full',
        '1/2' => 'w-1/2',
        '1/3' => 'w-1/3',
        '1/4' => 'w-1/4',
        '3/4' => 'w-3/4',
        'custom' => ''
    ];

    $roundedClasses = [
        'sm' => 'rounded',
        'md' => 'rounded-lg',
        'lg' => 'rounded-xl',
        'xl' => 'rounded-2xl',
        'full' => 'rounded-full'
    ];

    $baseClasses = collect([
        'bg-slate-200 dark:bg-slate-700',
        $animated ? 'animate-pulse' : '',
        $roundedClasses[$rounded] ?? 'rounded-lg',
        $widthClasses[$width] ?? 'w-full'
    ])->filter()->implode(' ');

    $heightStyle = $height ? "height: {$height};" : '';
@endphp

@if($type === 'card')
    <!-- Card Skeleton -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm ring-1 ring-slate-900/5 dark:ring-slate-100/5">
        <div class="space-y-4">
            <!-- Header -->
            <div class="flex items-center space-x-4">
                <div class="h-10 w-10 bg-slate-200 dark:bg-slate-700 rounded-xl {{ $animated ? 'animate-pulse' : '' }}"></div>
                <div class="space-y-2 flex-1">
                    <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-1/4 {{ $animated ? 'animate-pulse' : '' }}"></div>
                    <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded w-1/2 {{ $animated ? 'animate-pulse' : '' }}"></div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="space-y-2">
                @for($i = 0; $i < $lines; $i++)
                    <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded {{ $i === $lines - 1 ? 'w-3/4' : 'w-full' }} {{ $animated ? 'animate-pulse' : '' }}"></div>
                @endfor
            </div>
            
            <!-- Footer -->
            <div class="flex justify-between items-center pt-4">
                <div class="h-8 w-20 bg-slate-200 dark:bg-slate-700 rounded-lg {{ $animated ? 'animate-pulse' : '' }}"></div>
                <div class="h-8 w-16 bg-slate-200 dark:bg-slate-700 rounded-lg {{ $animated ? 'animate-pulse' : '' }}"></div>
            </div>
        </div>
    </div>

@elseif($type === 'table')
    <!-- Table Skeleton -->
    <div class="overflow-hidden shadow ring-1 ring-slate-900/5 dark:ring-slate-100/5 rounded-2xl">
        <div class="bg-white dark:bg-slate-800">
            <!-- Table Header -->
            <div class="bg-slate-50 dark:bg-slate-800/50 px-6 py-4 grid grid-cols-4 gap-4">
                @for($i = 0; $i < 4; $i++)
                    <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded {{ $animated ? 'animate-pulse' : '' }}"></div>
                @endfor
            </div>
            
            <!-- Table Rows -->
            @for($row = 0; $row < $lines; $row++)
                <div class="px-6 py-4 grid grid-cols-4 gap-4 border-t border-slate-200 dark:border-slate-700">
                    @for($col = 0; $col < 4; $col++)
                        @if($col === 0)
                            <div class="flex items-center space-x-3">
                                <div class="h-8 w-8 bg-slate-200 dark:bg-slate-700 rounded-full {{ $animated ? 'animate-pulse' : '' }}"></div>
                                <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded flex-1 {{ $animated ? 'animate-pulse' : '' }}"></div>
                            </div>
                        @else
                            <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded {{ $col === 3 ? 'w-3/4' : 'w-full' }} {{ $animated ? 'animate-pulse' : '' }}"></div>
                        @endif
                    @endfor
                </div>
            @endfor
        </div>
    </div>

@elseif($type === 'list')
    <!-- List Skeleton -->
    <div class="space-y-3">
        @for($i = 0; $i < $lines; $i++)
            <div class="flex items-center space-x-3 p-4 bg-white dark:bg-slate-800 rounded-xl">
                <div class="h-10 w-10 bg-slate-200 dark:bg-slate-700 rounded-xl {{ $animated ? 'animate-pulse' : '' }}"></div>
                <div class="space-y-2 flex-1">
                    <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-1/3 {{ $animated ? 'animate-pulse' : '' }}"></div>
                    <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded w-1/2 {{ $animated ? 'animate-pulse' : '' }}"></div>
                </div>
                <div class="h-8 w-20 bg-slate-200 dark:bg-slate-700 rounded-lg {{ $animated ? 'animate-pulse' : '' }}"></div>
            </div>
        @endfor
    </div>

@elseif($type === 'avatar')
    <!-- Avatar Skeleton -->
    <div class="flex items-center space-x-3">
        <div class="h-12 w-12 bg-slate-200 dark:bg-slate-700 rounded-full {{ $animated ? 'animate-pulse' : '' }}"></div>
        <div class="space-y-2">
            <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-24 {{ $animated ? 'animate-pulse' : '' }}"></div>
            <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded w-16 {{ $animated ? 'animate-pulse' : '' }}"></div>
        </div>
    </div>

@elseif($type === 'text')
    <!-- Text Skeleton -->
    <div class="space-y-2">
        @for($i = 0; $i < $lines; $i++)
            <div class="h-4 {{ $baseClasses }} {{ $i === $lines - 1 ? 'w-3/4' : '' }}" style="{{ $heightStyle }}"></div>
        @endfor
    </div>

@else
    <!-- Default Skeleton -->
    <div class="{{ $baseClasses }}" style="height: {{ $height ?: '1rem' }}; {{ $heightStyle }}"></div>
@endif