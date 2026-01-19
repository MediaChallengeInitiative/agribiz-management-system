@props([
    'headers' => [],
    'responsive' => true,
    'striped' => true,
    'hover' => true,
    'sticky' => false
])

@php
    $tableClasses = collect([
        'min-w-full divide-y divide-slate-200 dark:divide-slate-700',
        $responsive ? 'table-auto' : ''
    ])->filter()->implode(' ');

    $headerClasses = collect([
        'bg-slate-50 dark:bg-slate-800/50',
        $sticky ? 'sticky top-0 z-10' : ''
    ])->filter()->implode(' ');

    $bodyClasses = collect([
        'bg-white dark:bg-slate-900 divide-y divide-slate-200 dark:divide-slate-700',
        $striped ? '[&>tr:nth-child(even)]:bg-slate-50 dark:[&>tr:nth-child(even)]:bg-slate-800/50' : '',
        $hover ? '[&>tr]:hover:bg-slate-100 dark:[&>tr]:hover:bg-slate-700/50' : ''
    ])->filter()->implode(' ');
@endphp

<div class="overflow-hidden shadow ring-1 ring-slate-900/5 dark:ring-slate-100/5 rounded-2xl">
    <div class="{{ $responsive ? 'overflow-x-auto' : '' }}">
        <table {{ $attributes->merge(['class' => $tableClasses]) }}>
            @if($headers)
                <thead class="{{ $headerClasses }}">
                    <tr>
                        @foreach($headers as $header)
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-900 dark:text-slate-100 uppercase tracking-wider">
                                {{ $header }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
            @endif

            <tbody class="{{ $bodyClasses }}">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>