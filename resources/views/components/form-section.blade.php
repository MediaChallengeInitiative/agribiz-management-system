@props([
    'title' => '',
    'description' => ''
])

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
    @if($title)
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">{{ $title }}</h3>
        @if($description)
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ $description }}</p>
        @endif
    </div>
    @endif

    <div class="p-6">
        {{ $slot }}
    </div>
</div>