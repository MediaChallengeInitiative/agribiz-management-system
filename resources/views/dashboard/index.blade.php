<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Dashboard</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Welcome back, {{ auth()->user()->name }}! Here's what's happening in your agricultural business.
                </p>
            </div>
            <div class="flex items-center space-x-3">
                <!-- Date Range Filter -->
                <form method="GET" class="flex items-center space-x-2">
                    <input type="date" 
                           name="start_date" 
                           value="{{ $startDate }}"
                           class="border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                    <span class="text-gray-500">to</span>
                    <input type="date" 
                           name="end_date" 
                           value="{{ $endDate }}"
                           class="border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                    <button type="submit" 
                            class="bg-primary-600 text-white px-4 py-2 rounded-md text-sm hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500">
                        Filter
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <!-- Alerts -->
    @if(!empty($alerts))
        <div class="mb-6 space-y-4">
            @foreach($alerts as $alert)
                <div class="bg-{{ $alert['type'] === 'warning' ? 'yellow' : 'red' }}-50 border-l-4 border-{{ $alert['type'] === 'warning' ? 'yellow' : 'red' }}-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-{{ $alert['type'] === 'warning' ? 'yellow' : 'red' }}-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-{{ $alert['type'] === 'warning' ? 'yellow' : 'red' }}-800">{{ $alert['title'] }}</h3>
                            <div class="mt-2 text-sm text-{{ $alert['type'] === 'warning' ? 'yellow' : 'red' }}-700">
                                <p>{{ $alert['message'] }}</p>
                            </div>
                            <div class="mt-4">
                                <a href="{{ $alert['link'] }}" class="text-{{ $alert['type'] === 'warning' ? 'yellow' : 'red' }}-700 underline text-sm hover:text-{{ $alert['type'] === 'warning' ? 'yellow' : 'red' }}-600">
                                    View Details →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Farmers Card -->
        <div class="glass-effect overflow-hidden shadow-lg rounded-2xl border border-white/20 hover-lift group">
            <div class="p-6 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-purple-500/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex items-center relative z-10">
                    <div class="flex-shrink-0">
                        <div class="h-14 w-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/25">
                            <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-semibold text-gray-600 truncate uppercase tracking-wider">Total Farmers</dt>
                            <dd class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">{{ number_format($stats['farmers']['total']) }}</dd>
                            <dd class="text-sm flex items-center mt-1 font-medium {{ $stats['farmers']['growth'] >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                                @if($stats['farmers']['growth'] > 0)
                                    <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L6.707 7.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $stats['farmers']['growth'] }}% growth
                                @elseif($stats['farmers']['growth'] < 0)
                                    <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M14.707 12.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 14.586V3a1 1 0 012 0v11.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ abs($stats['farmers']['growth']) }}% decline
                                @else
                                    <div class="h-1 w-1 bg-gray-400 rounded-full mr-2"></div>
                                    No change
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loans Card -->
        <div class="glass-effect overflow-hidden shadow-lg rounded-2xl border border-white/20 hover-lift group">
            <div class="p-6 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-teal-500/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex items-center relative z-10">
                    <div class="flex-shrink-0">
                        <div class="h-14 w-14 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/25">
                            <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-semibold text-gray-600 truncate uppercase tracking-wider">Active Loans</dt>
                            <dd class="text-3xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">{{ number_format($stats['loans']['active']) }}</dd>
                            <dd class="text-sm text-gray-700 font-medium mt-1">
                                UGX {{ number_format($stats['loans']['outstanding']) }} outstanding
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenue Card -->
        <div class="glass-effect overflow-hidden shadow-lg rounded-2xl border border-white/20 hover-lift group">
            <div class="p-6 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-amber-500/10 to-orange-500/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex items-center relative z-10">
                    <div class="flex-shrink-0">
                        <div class="h-14 w-14 bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-500/25">
                            <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-semibold text-gray-600 truncate uppercase tracking-wider">Revenue</dt>
                            <dd class="text-3xl font-bold bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent">UGX {{ number_format($stats['produce']['revenue']) }}</dd>
                            <dd class="text-sm text-gray-700 font-medium mt-1">
                                {{ $stats['produce']['transactions_count'] }} transactions
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employees Card -->
        <div class="glass-effect overflow-hidden shadow-lg rounded-2xl border border-white/20 hover-lift group">
            <div class="p-6 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 to-pink-500/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex items-center relative z-10">
                    <div class="flex-shrink-0">
                        <div class="h-14 w-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg shadow-purple-500/25">
                            <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-semibold text-gray-600 truncate uppercase tracking-wider">Active Employees</dt>
                            <dd class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">{{ number_format($stats['employees']['active']) }}</dd>
                            <dd class="text-sm text-gray-700 font-medium mt-1">
                                {{ number_format($stats['employees']['total']) }} total employees
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Loan Status Chart -->
        <div class="glass-effect p-8 rounded-2xl shadow-lg border border-white/20 hover-lift">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-800">Loan Status Distribution</h3>
                <div class="h-10 w-10 bg-gradient-to-br from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
            <div class="h-64 relative">
                <canvas id="loanStatusChart"></canvas>
            </div>
        </div>

        <!-- Monthly Revenue Chart -->
        <div class="glass-effect p-8 rounded-2xl shadow-lg border border-white/20 hover-lift">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-800">Monthly Revenue Trend</h3>
                <div class="h-10 w-10 bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl flex items-center justify-center">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
            </div>
            <div class="h-64 relative">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="glass-effect shadow-lg rounded-2xl border border-white/20 hover-lift">
        <div class="px-8 py-6 border-b border-white/10">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-800">Recent Activities</h3>
                <div class="h-10 w-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-xl flex items-center justify-center">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="p-8">
            @if(!empty($recentActivities))
                <div class="flow-root">
                    <ul class="-mb-8">
                        @foreach($recentActivities as $index => $activity)
                            <li>
                                <div class="relative pb-8">
                                    @if(!$loop->last)
                                        <span class="absolute top-6 left-6 -ml-px h-full w-0.5 bg-gradient-to-b from-blue-200 to-purple-200"></span>
                                    @endif
                                    <div class="relative flex items-start space-x-4 group">
                                        <div class="relative">
                                            <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center shadow-lg shadow-blue-500/25 ring-4 ring-white group-hover:scale-110 transition-transform">
                                                @if($activity['type'] === 'farmer_registered')
                                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                                    </svg>
                                                @elseif($activity['type'] === 'loan_issued')
                                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                    </svg>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="min-w-0 flex-1 bg-white/40 backdrop-blur-sm rounded-xl p-4 border border-white/20 group-hover:bg-white/60 transition-colors">
                                            <div class="text-sm">
                                                <span class="font-semibold text-gray-900">{{ $activity['title'] }}</span>
                                            </div>
                                            <p class="mt-1 text-sm text-gray-600 font-medium">
                                                {{ $activity['time']->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="h-16 w-16 mx-auto bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl flex items-center justify-center mb-4">
                        <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                    </div>
                    <p class="text-gray-500 font-medium">No recent activities to display</p>
                    <p class="text-gray-400 text-sm mt-1">Activities will appear here as they happen</p>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        // Loan Status Chart
        const loanStatusCtx = document.getElementById('loanStatusChart').getContext('2d');
        new Chart(loanStatusCtx, {
            type: 'doughnut',
            data: {
                labels: @json($chartsData['loan_status']['labels']),
                datasets: [{
                    data: @json($chartsData['loan_status']['data']),
                    backgroundColor: @json($chartsData['loan_status']['colors']),
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });

        // Revenue Trend Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: @json($chartsData['monthly_revenue']['labels']),
                datasets: [{
                    label: 'Revenue (UGX)',
                    data: @json($chartsData['monthly_revenue']['data']),
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'UGX ' + value.toLocaleString();
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>