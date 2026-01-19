<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                    Loan #{{ $loan->loan_number }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    Detailed loan information and repayment history
                </p>
            </div>
            <div class="flex items-center space-x-3">
                @if(in_array($loan->status, ['pending', 'active']))
                <a href="{{ route('loans.edit', $loan) }}" 
                   class="inline-flex items-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-xl transition-all duration-200 space-x-2">
                    <i class="fas fa-edit"></i>
                    <span>Edit Loan</span>
                </a>
                @endif
                <a href="{{ route('loans.index') }}" 
                   class="inline-flex items-center px-4 py-2.5 bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 text-sm font-medium rounded-xl transition-all duration-200 space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Loans</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Status and Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Loan Status -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Loan Status</h3>
                    @if($loan->status === 'active')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                            <span class="w-2 h-2 mr-2 bg-blue-400 rounded-full"></span>
                            Active
                        </span>
                    @elseif($loan->status === 'pending')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">
                            <span class="w-2 h-2 mr-2 bg-amber-400 rounded-full"></span>
                            Pending Approval
                        </span>
                    @elseif($loan->status === 'completed')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                            <span class="w-2 h-2 mr-2 bg-emerald-400 rounded-full"></span>
                            Completed
                        </span>
                    @elseif($loan->status === 'overdue')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                            <span class="w-2 h-2 mr-2 bg-red-400 rounded-full animate-pulse"></span>
                            Overdue
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-slate-100 text-slate-800 dark:bg-slate-900/30 dark:text-slate-300">
                            {{ ucfirst($loan->status) }}
                        </span>
                    @endif
                </div>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Application Date</p>
                        <p class="text-lg font-medium text-slate-800 dark:text-slate-100">{{ $loan->created_at->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Due Date</p>
                        <p class="text-lg font-medium text-slate-800 dark:text-slate-100">{{ $loan->due_date->format('M d, Y') }}</p>
                    </div>
                    @if($loan->approved_at)
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Approved Date</p>
                        <p class="text-lg font-medium text-slate-800 dark:text-slate-100">{{ $loan->approved_at->format('M d, Y') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Loan Amount Info -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">Loan Amount</h3>
                    <div class="bg-white/20 rounded-xl p-2">
                        <i class="fas fa-hand-holding-usd text-xl"></i>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="text-3xl font-bold">UGX {{ number_format($loan->amount, 0) }}</p>
                    <p class="text-blue-100 text-sm">@ {{ $loan->interest_rate }}% interest rate</p>
                    <p class="text-blue-100 text-sm">{{ $loan->duration }} {{ $loan->duration_unit }} term</p>
                </div>
            </div>

            <!-- Repayment Progress -->
            @php
                $totalRepayments = $loan->repayments->sum('amount') ?? 0;
                $totalExpected = $loan->amount + (($loan->amount * $loan->interest_rate * ($loan->duration_unit == 'years' ? $loan->duration * 12 : $loan->duration)) / (100 * 12));
                $progressPercentage = $totalExpected > 0 ? min(($totalRepayments / $totalExpected) * 100, 100) : 0;
            @endphp
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">Repayment Progress</h3>
                    <div class="bg-white/20 rounded-xl p-2">
                        <i class="fas fa-chart-pie text-xl"></i>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-emerald-100">Progress</span>
                        <span>{{ number_format($progressPercentage, 1) }}%</span>
                    </div>
                    <div class="w-full bg-white/20 rounded-full h-2">
                        <div class="bg-white rounded-full h-2" style="width: {{ $progressPercentage }}%"></div>
                    </div>
                    <div class="space-y-1 text-sm">
                        <div class="flex justify-between">
                            <span class="text-emerald-100">Paid</span>
                            <span>UGX {{ number_format($totalRepayments, 0) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-emerald-100">Expected</span>
                            <span>UGX {{ number_format($totalExpected, 0) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Farmer and Loan Details -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Farmer Information -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Farmer Information</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center space-x-4">
                        <div class="h-16 w-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white text-xl font-bold">
                            {{ substr($loan->farmer->name ?? 'U', 0, 1) }}
                        </div>
                        <div>
                            <h4 class="text-lg font-medium text-slate-800 dark:text-slate-100">{{ $loan->farmer->name ?? 'Unknown Farmer' }}</h4>
                            <p class="text-sm text-slate-600 dark:text-slate-400">ID: {{ $loan->farmer->farmer_id ?? 'N/A' }}</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Phone</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">{{ $loan->farmer->phone ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Email</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">{{ $loan->farmer->email ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Branch</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">{{ $loan->farmer->branch->name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Farm Size</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">{{ $loan->farmer->farm_size ? $loan->farmer->farm_size . ' acres' : 'N/A' }}</p>
                        </div>
                    </div>
                    
                    @if($loan->farmer->address)
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Address</p>
                        <p class="font-medium text-slate-800 dark:text-slate-100">{{ $loan->farmer->address }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Loan Details -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Loan Details</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Loan Number</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">{{ $loan->loan_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Purpose</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">{{ ucwords(str_replace('_', ' ', $loan->purpose)) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Interest Rate</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">{{ $loan->interest_rate }}% per annum</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Duration</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">{{ $loan->duration }} {{ $loan->duration_unit }}</p>
                        </div>
                        @if($loan->collateral)
                        <div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Collateral</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">{{ ucwords(str_replace('_', ' ', $loan->collateral)) }}</p>
                        </div>
                        @endif
                        @if($loan->approved_by)
                        <div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Approved By</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">{{ $loan->approver->name ?? 'N/A' }}</p>
                        </div>
                        @endif
                    </div>
                    
                    @if($loan->notes)
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Notes</p>
                        <div class="mt-2 bg-slate-50 dark:bg-slate-900/50 rounded-xl p-3">
                            <p class="text-sm text-slate-800 dark:text-slate-100">{{ $loan->notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Repayment History -->
        @if($loan->status === 'active' && $loan->repayments->count() > 0)
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Repayment History</h3>
                    <span class="text-sm text-slate-600 dark:text-slate-400">{{ $loan->repayments->count() }} payments</span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 dark:bg-slate-900/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Method</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Reference</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @foreach($loan->repayments->sortByDesc('payment_date') as $repayment)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-slate-900 dark:text-slate-100">
                                    {{ $repayment->payment_date->format('M d, Y') }}
                                </div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $repayment->payment_date->format('h:i A') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-emerald-600">
                                    UGX {{ number_format($repayment->amount, 0) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                    {{ ucfirst($repayment->payment_method ?? 'cash') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                                {{ $repayment->reference_number ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400">
                                <div class="max-w-xs truncate">
                                    {{ $repayment->notes ?? '-' }}
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Action Buttons for Active Loans -->
        @if($loan->status === 'active')
        <div class="flex justify-center">
            <div class="flex items-center space-x-4">
                <a href="{{ route('loans.repayments.create', $loan) }}" 
                   class="inline-flex items-center px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-xl shadow-sm hover:shadow-md transition-all duration-200 space-x-2">
                    <i class="fas fa-money-check-alt"></i>
                    <span>Record Payment</span>
                </a>
                <a href="{{ route('loans.receipt', $loan) }}" 
                   class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl shadow-sm hover:shadow-md transition-all duration-200 space-x-2">
                    <i class="fas fa-file-pdf"></i>
                    <span>Download Receipt</span>
                </a>
            </div>
        </div>
        @endif

        <!-- Pending Approval Actions -->
        @if($loan->status === 'pending')
        <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-amber-800 dark:text-amber-300">Pending Approval</h3>
                    <p class="text-sm text-amber-600 dark:text-amber-400 mt-1">This loan is awaiting approval. Choose an action below.</p>
                </div>
                <div class="flex items-center space-x-3">
                    <form action="{{ route('loans.approve', $loan) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                class="btn-delete inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-xl transition-all duration-200 space-x-2"
                                data-item-name="this loan for approval">
                            <i class="fas fa-check"></i>
                            <span>Approve</span>
                        </button>
                    </form>
                    <form action="{{ route('loans.reject', $loan) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                class="btn-delete inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-xl transition-all duration-200 space-x-2"
                                data-item-name="this loan for rejection">
                            <i class="fas fa-times"></i>
                            <span>Reject</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>