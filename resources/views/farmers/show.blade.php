<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                    Farmer Details
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    View complete information for {{ $farmer->name }}
                </p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('farmers.edit', $farmer) }}" 
                   class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl shadow-sm hover:shadow-md transition-all duration-200 space-x-2">
                    <i class="fas fa-edit"></i>
                    <span>Edit Farmer</span>
                </a>
                <a href="{{ route('farmers.index') }}" 
                   class="inline-flex items-center px-4 py-2.5 bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 text-sm font-medium rounded-xl transition-all duration-200 space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Farmers</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Farmer Profile -->
            <div class="space-y-6">
                <!-- Profile Card -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center space-x-4">
                            <div class="h-20 w-20 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-3xl font-bold">
                                {{ substr($farmer->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-slate-800 dark:text-slate-100">{{ $farmer->name }}</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400">ID: {{ $farmer->farmer_id }}</p>
                                @if($farmer->status === 'active')
                                    <span class="inline-flex items-center mt-2 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                                        <span class="w-1.5 h-1.5 mr-1.5 bg-emerald-400 rounded-full"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center mt-2 px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-900/30 dark:text-slate-300">
                                        <span class="w-1.5 h-1.5 mr-1.5 bg-slate-400 rounded-full"></span>
                                        Inactive
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700">
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Contact Information</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Phone</p>
                            <p class="text-sm text-slate-900 dark:text-slate-100">{{ $farmer->phone }}</p>
                        </div>
                        @if($farmer->email)
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Email</p>
                            <p class="text-sm text-slate-900 dark:text-slate-100">{{ $farmer->email }}</p>
                        </div>
                        @endif
                        @if($farmer->address)
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Address</p>
                            <p class="text-sm text-slate-900 dark:text-slate-100">{{ $farmer->address }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Farm Information -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700">
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Farm Details</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Branch</p>
                            <p class="text-sm text-slate-900 dark:text-slate-100">{{ $farmer->branch->name ?? 'N/A' }}</p>
                        </div>
                        @if($farmer->farm_size)
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Farm Size</p>
                            <p class="text-sm text-slate-900 dark:text-slate-100">{{ $farmer->farm_size }} acres</p>
                        </div>
                        @endif
                        @if($farmer->primary_crop)
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Primary Crop</p>
                            <p class="text-sm text-slate-900 dark:text-slate-100">{{ $farmer->primary_crop }}</p>
                        </div>
                        @endif
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Member Since</p>
                            <p class="text-sm text-slate-900 dark:text-slate-100">{{ $farmer->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Activity & Stats -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Statistics Overview -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm font-medium">Active Loans</p>
                                <p class="text-3xl font-bold mt-1">{{ $farmer->loans()->where('status', 'active')->count() }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-3">
                                <i class="fas fa-hand-holding-usd text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100 text-sm font-medium">Total Purchases</p>
                                <p class="text-3xl font-bold mt-1">{{ $farmer->purchases()->count() }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-3">
                                <i class="fas fa-shopping-cart text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-emerald-100 text-sm font-medium">Total Amount</p>
                                <p class="text-2xl font-bold mt-1">UGX {{ number_format($farmer->loans()->sum('amount'), 0) }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-3">
                                <i class="fas fa-coins text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Loans -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Recent Loans</h3>
                        <a href="{{ route('loans.create') }}?farmer_id={{ $farmer->id }}" 
                           class="text-sm text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300 font-medium">
                            New Loan
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-slate-50 dark:bg-slate-900/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Loan ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                                @forelse($farmer->loans()->latest()->limit(5)->get() as $loan)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900 dark:text-slate-100">
                                        {{ $loan->loan_number }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900 dark:text-slate-100">
                                        UGX {{ number_format($loan->amount, 0) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($loan->status === 'active')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                                Active
                                            </span>
                                        @elseif($loan->status === 'completed')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                                                Completed
                                            </span>
                                        @elseif($loan->status === 'overdue')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                                Overdue
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-900/30 dark:text-slate-300">
                                                {{ ucfirst($loan->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                                        {{ $loan->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <a href="{{ route('loans.show', $loan) }}" 
                                           class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400">
                                        No loans found for this farmer
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Purchases -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Recent Purchases</h3>
                        <a href="{{ route('purchases.create') }}?farmer_id={{ $farmer->id }}" 
                           class="text-sm text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300 font-medium">
                            New Purchase
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-slate-50 dark:bg-slate-900/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Product</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Quantity</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                                @forelse($farmer->purchases()->latest()->limit(5)->get() as $purchase)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                                        {{ $purchase->purchase_date->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900 dark:text-slate-100">
                                        {{ $purchase->produce->name ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900 dark:text-slate-100">
                                        {{ $purchase->quantity }} {{ $purchase->unit }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900 dark:text-slate-100">
                                        UGX {{ number_format($purchase->total_amount, 0) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <a href="{{ route('purchases.show', $purchase) }}" 
                                           class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400">
                                        No purchases found for this farmer
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>