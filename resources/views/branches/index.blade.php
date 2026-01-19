<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                    Branch Management
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    Manage business branches and locations
                </p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('branches.create') }}" 
                   class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl shadow-sm hover:shadow-md transition-all duration-200 space-x-2">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add Branch</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-indigo-100 text-sm font-medium">Total Branches</p>
                        <p class="text-3xl font-bold mt-1">{{ \App\Models\Branch::count() }}</p>
                    </div>
                    <div class="bg-white/20 rounded-xl p-3">
                        <i class="fas fa-building text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-emerald-100 text-sm font-medium">Active Branches</p>
                        <p class="text-3xl font-bold mt-1">{{ \App\Models\Branch::where('status', 'active')->count() }}</p>
                    </div>
                    <div class="bg-white/20 rounded-xl p-3">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Total Farmers</p>
                        <p class="text-3xl font-bold mt-1">{{ \App\Models\Farmer::count() }}</p>
                    </div>
                    <div class="bg-white/20 rounded-xl p-3">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium">Total Employees</p>
                        <p class="text-3xl font-bold mt-1">{{ \App\Models\Employee::count() }}</p>
                    </div>
                    <div class="bg-white/20 rounded-xl p-3">
                        <i class="fas fa-user-tie text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Filter -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <div class="relative">
                        <input type="text" 
                               id="search" 
                               placeholder="Search by branch name, code, or location..."
                               class="w-full pl-11 pr-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-slate-400"></i>
                        </div>
                    </div>
                </div>
                
                <div>
                    <select class="w-full px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Branches Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($branches ?? [] as $branch)
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden hover:shadow-lg transition-shadow duration-200">
                <!-- Branch Header -->
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 p-6 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold">{{ $branch->name ?? 'Main Branch' }}</h3>
                        @if(($branch->status ?? 'active') === 'active')
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-white/20 text-white">
                                <span class="w-1.5 h-1.5 mr-1.5 bg-emerald-400 rounded-full"></span>
                                Active
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-white/20 text-white">
                                <span class="w-1.5 h-1.5 mr-1.5 bg-slate-400 rounded-full"></span>
                                Inactive
                            </span>
                        @endif
                    </div>
                    
                    <div class="text-indigo-100 text-sm">
                        <p><i class="fas fa-code mr-2"></i>{{ $branch->branch_code ?? 'BR001' }}</p>
                    </div>
                </div>

                <!-- Branch Details -->
                <div class="p-6 space-y-4">
                    <div>
                        <h4 class="text-sm font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Contact Information</h4>
                        <div class="mt-2 space-y-1">
                            <p class="text-sm text-slate-900 dark:text-slate-100 flex items-center">
                                <i class="fas fa-phone w-4 text-slate-400 mr-2"></i>
                                {{ $branch->phone ?? '+256 700 000000' }}
                            </p>
                            <p class="text-sm text-slate-900 dark:text-slate-100 flex items-center">
                                <i class="fas fa-envelope w-4 text-slate-400 mr-2"></i>
                                {{ $branch->email ?? 'branch@example.com' }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Location</h4>
                        <p class="mt-2 text-sm text-slate-900 dark:text-slate-100 flex items-start">
                            <i class="fas fa-map-marker-alt w-4 text-slate-400 mr-2 mt-0.5"></i>
                            {{ $branch->address ?? 'Kampala, Uganda' }}
                        </p>
                    </div>

                    <!-- Branch Statistics -->
                    <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-200 dark:border-slate-700">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-indigo-600">{{ $branch->farmers_count ?? rand(15, 50) }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Farmers</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-emerald-600">{{ $branch->employees_count ?? rand(3, 8) }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Employees</p>
                        </div>
                    </div>

                    @if($branch->manager ?? null)
                    <div>
                        <h4 class="text-sm font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Branch Manager</h4>
                        <div class="mt-2 flex items-center">
                            <div class="h-8 w-8 bg-gradient-to-br from-emerald-500 to-green-600 rounded-full flex items-center justify-center text-white text-xs font-semibold mr-3">
                                {{ substr($branch->manager ?? 'John Doe', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-900 dark:text-slate-100">{{ $branch->manager ?? 'John Doe' }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Branch Manager</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Branch Actions -->
                <div class="px-6 py-4 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('branches.show', $branch->id ?? 1) }}" 
                               class="text-slate-600 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors duration-200"
                               title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('branches.edit', $branch->id ?? 1) }}" 
                               class="text-slate-600 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400 transition-colors duration-200"
                               title="Edit Branch">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('farmers.index', ['branch' => $branch->id ?? 1]) }}" 
                               class="text-slate-600 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition-colors duration-200"
                               title="View Farmers">
                                <i class="fas fa-users"></i>
                            </a>
                        </div>
                        
                        <div class="text-xs text-slate-500 dark:text-slate-400">
                            Est. {{ $branch->established_date ? \Carbon\Carbon::parse($branch->established_date)->format('Y') : '2023' }}
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full">
                <div class="text-center py-12">
                    <div class="rounded-full bg-slate-100 dark:bg-slate-800 p-4 mx-auto mb-4 w-16 h-16 flex items-center justify-center">
                        <i class="fas fa-building text-2xl text-slate-400"></i>
                    </div>
                    <h3 class="text-lg font-medium text-slate-900 dark:text-slate-100 mb-2">No branches found</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">Get started by creating your first branch location.</p>
                    <a href="{{ route('branches.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl transition-all duration-200 space-x-2">
                        <i class="fas fa-plus"></i>
                        <span>Add First Branch</span>
                    </a>
                </div>
            </div>
            @endforelse
        </div>

        @if(isset($branches) && $branches->hasPages())
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 px-6 py-4">
            {{ $branches->links() }}
        </div>
        @endif
    </div>
</x-app-layout>