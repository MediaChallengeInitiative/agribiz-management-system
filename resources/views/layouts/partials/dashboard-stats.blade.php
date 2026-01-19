@php
    // Get statistics from the database
    $overdueLoans = \App\Models\Loan::where('status', 'overdue')->count();
    $totalFarmers = \App\Models\Farmer::where('status', 'active')->count();
    $activeLoans = \App\Models\Loan::where('status', 'active')->count();
    $activeLoanAmount = \App\Models\Loan::where('status', 'active')->sum('balance');
    $revenue = \App\Models\Sale::sum('total_amount');
    $revenueTransactions = \App\Models\Sale::count();
    $activeEmployees = \App\Models\Employee::where('status', 'active')->count();
    $totalEmployees = \App\Models\Employee::count();
@endphp

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
    <!-- Overdue Loans Card -->
    <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
        <dt>
            <div class="absolute rounded-md bg-red-500 p-3">
                <i class="fas fa-exclamation-triangle h-6 w-6 text-white"></i>
            </div>
            <p class="ml-16 truncate text-sm font-medium text-gray-500">Overdue Loans</p>
        </dt>
        <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
            <p class="text-2xl font-semibold text-gray-900">{{ $overdueLoans }} loans are overdue</p>
        </dd>
        <div class="absolute inset-x-0 bottom-0 bg-red-50 px-4 py-4 sm:px-6">
            <div class="text-sm">
                <a href="#" class="font-medium text-red-600 hover:text-red-500">
                    View Details →
                </a>
            </div>
        </div>
    </div>

    <!-- Total Farmers Card -->
    <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
        <dt>
            <div class="absolute rounded-md bg-blue-500 p-3">
                <i class="fas fa-users h-6 w-6 text-white"></i>
            </div>
            <p class="ml-16 truncate text-sm font-medium text-gray-500">Total Farmers</p>
        </dt>
        <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
            <p class="text-2xl font-semibold text-gray-900">{{ $totalFarmers }}</p>
            <p class="ml-2 flex items-baseline text-sm font-semibold text-gray-600">
                <span class="text-gray-500">No change</span>
            </p>
        </dd>
    </div>

    <!-- Active Loans Card -->
    <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
        <dt>
            <div class="absolute rounded-md bg-green-500 p-3">
                <i class="fas fa-hand-holding-usd h-6 w-6 text-white"></i>
            </div>
            <p class="ml-16 truncate text-sm font-medium text-gray-500">Active Loans</p>
        </dt>
        <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
            <p class="text-2xl font-semibold text-gray-900">{{ $activeLoans }}</p>
        </dd>
        <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
            <div class="text-sm text-gray-600">
                UGX {{ number_format($activeLoanAmount) }} outstanding
            </div>
        </div>
    </div>

    <!-- Revenue Card -->
    <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
        <dt>
            <div class="absolute rounded-md bg-indigo-500 p-3">
                <i class="fas fa-chart-line h-6 w-6 text-white"></i>
            </div>
            <p class="ml-16 truncate text-sm font-medium text-gray-500">Revenue</p>
        </dt>
        <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
            <p class="text-2xl font-semibold text-gray-900">UGX {{ number_format($revenue) }}</p>
        </dd>
        <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
            <div class="text-sm text-gray-600">
                {{ $revenueTransactions }} transactions
            </div>
        </div>
    </div>

    <!-- Active Employees Card -->
    <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
        <dt>
            <div class="absolute rounded-md bg-purple-500 p-3">
                <i class="fas fa-user-tie h-6 w-6 text-white"></i>
            </div>
            <p class="ml-16 truncate text-sm font-medium text-gray-500">Active Employees</p>
        </dt>
        <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
            <p class="text-2xl font-semibold text-gray-900">{{ $activeEmployees }}</p>
        </dd>
        <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
            <div class="text-sm text-gray-600">
                {{ $totalEmployees }} total employees
            </div>
        </div>
    </div>
</div>