@props([
    'title' => '',
    'description' => '',
    'createRoute' => null,
    'createText' => 'Add New'
])

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
    @if($title || $createRoute)
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
        <div>
            @if($title)
                <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">{{ $title }}</h3>
            @endif
            @if($description)
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ $description }}</p>
            @endif
        </div>
        @if($createRoute)
            <a href="{{ $createRoute }}" 
               class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl shadow-sm hover:shadow-md transition-all duration-200 space-x-2">
                <i class="fas fa-plus"></i>
                <span>{{ $createText }}</span>
            </a>
        @endif
    </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full">
            {{ $slot }}
        </table>
    </div>
</div>