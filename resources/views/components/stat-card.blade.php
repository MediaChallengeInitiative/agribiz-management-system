@props([
    'title' => '',
    'value' => '',
    'icon' => 'fas fa-chart-line',
    'color' => 'indigo'
])

@php
    $colorClasses = [
        'indigo' => 'from-indigo-500 to-indigo-600 text-indigo-100',
        'emerald' => 'from-emerald-500 to-emerald-600 text-emerald-100',
        'blue' => 'from-blue-500 to-blue-600 text-blue-100',
        'purple' => 'from-purple-500 to-purple-600 text-purple-100',
        'amber' => 'from-amber-500 to-amber-600 text-amber-100',
        'red' => 'from-red-500 to-red-600 text-red-100',
        'slate' => 'from-slate-500 to-slate-600 text-slate-100',
    ];
    $bgColor = $colorClasses[$color] ?? $colorClasses['indigo'];
@endphp

<div class="bg-gradient-to-br {{ $bgColor }} rounded-2xl p-6 text-white">
    <div class="flex items-center justify-between">
        <div>
            <p class="{{ str_replace('to-', '', explode(' ', $bgColor)[2]) }} text-sm font-medium">{{ $title }}</p>
            <p class="text-3xl font-bold mt-1">{{ $value }}</p>
        </div>
        <div class="bg-white/20 rounded-xl p-3">
            <i class="{{ $icon }} text-2xl"></i>
        </div>
    </div>
</div>