@php
    // Get loan statistics for the chart
    $loanStats = \App\Models\Loan::select('status', \DB::raw('count(*) as count'))
        ->groupBy('status')
        ->get()
        ->pluck('count', 'status')
        ->toArray();
    
    $statusColors = [
        'active' => 'bg-blue-500',
        'partial' => 'bg-yellow-500', 
        'cleared' => 'bg-green-500',
        'overdue' => 'bg-red-500',
        'defaulted' => 'bg-gray-500'
    ];
@endphp

<div class="rounded-lg bg-white shadow">
    <div class="px-4 py-5 sm:p-6">
        <h3 class="text-base font-semibold leading-6 text-gray-900">Loan Status Distribution</h3>
        <div class="mt-5">
            <!-- Chart placeholder -->
            <div class="relative">
                <div class="flex h-64 items-center justify-center rounded-lg border-2 border-dashed border-gray-300">
                    <div class="text-center">
                        <i class="fas fa-chart-pie text-4xl text-gray-400 mb-2"></i>
                        <p class="text-sm text-gray-600">Loan Status Distribution Chart</p>
                        <p class="text-xs text-gray-500 mt-1">(Chart.js integration pending)</p>
                    </div>
                </div>
            </div>
            
            <!-- Legend -->
            <div class="mt-6 grid grid-cols-2 gap-4">
                @foreach($loanStats as $status => $count)
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full {{ $statusColors[$status] ?? 'bg-gray-400' }} mr-2"></div>
                        <span class="text-sm text-gray-600 capitalize">{{ str_replace('_', ' ', $status) }}: {{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Revenue Trend Chart -->
<div class="rounded-lg bg-white shadow mt-6">
    <div class="px-4 py-5 sm:p-6">
        <h3 class="text-base font-semibold leading-6 text-gray-900">Monthly Revenue Trend</h3>
        <div class="mt-5">
            <!-- Chart placeholder -->
            <div class="relative">
                <div class="flex h-64 items-center justify-center rounded-lg border-2 border-dashed border-gray-300">
                    <div class="text-center">
                        <i class="fas fa-chart-line text-4xl text-gray-400 mb-2"></i>
                        <p class="text-sm text-gray-600">Monthly Revenue Trend</p>
                        <p class="text-xs text-gray-500 mt-1">(Chart.js integration pending)</p>
                    </div>
                </div>
            </div>
            
            <!-- Sample data display -->
            <div class="mt-4 flex justify-between text-sm text-gray-600">
                <span>Jan: UGX 5.2M</span>
                <span>Feb: UGX 6.8M</span>
                <span>Mar: UGX 4.9M</span>
                <span>Apr: UGX 7.1M</span>
                <span>May: UGX 8.3M</span>
                <span>Current: UGX 6.5M</span>
            </div>
        </div>
    </div>
</div>