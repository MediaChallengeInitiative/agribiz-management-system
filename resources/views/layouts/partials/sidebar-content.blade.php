<!-- Logo -->
<div class="flex h-16 shrink-0 items-center">
    <div class="flex items-center group cursor-pointer">
        <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg group-hover:shadow-xl transition-shadow duration-300">
            <i class="fas fa-seedling text-white text-xl"></i>
        </div>
        <div class="ml-3">
            <h1 class="text-xl font-bold text-slate-900 dark:text-slate-100 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors duration-200">AgriBusiness</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400">Management System</p>
        </div>
    </div>
</div>

<!-- Navigation -->
<nav class="flex flex-1 flex-col">
    <ul role="list" class="flex flex-1 flex-col gap-y-7">
        <!-- Main Navigation -->
        <li>
            <ul role="list" class="-mx-2 space-y-1">
                <li>
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-transparent text-slate-700 hover:text-indigo-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-indigo-400 dark:hover:bg-slate-800' }} group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold border-l-4 transition-all duration-200 hover:translate-x-1">
                        <div class="{{ request()->routeIs('dashboard') ? 'bg-indigo-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-indigo-500 group-hover:text-white dark:bg-slate-700 dark:text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center transition-all duration-200">
                            <i class="fas fa-chart-pie text-sm"></i>
                        </div>
                        <span class="truncate">Dashboard</span>
                        @if(request()->routeIs('dashboard'))
                            <div class="ml-auto">
                                <div class="h-2 w-2 bg-indigo-500 dark:bg-indigo-400 rounded-full animate-pulse"></div>
                            </div>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('farmers.index') }}" class="{{ request()->routeIs('farmers.*') ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-transparent text-slate-700 hover:text-indigo-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-indigo-400 dark:hover:bg-slate-800' }} group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold border-l-4 transition-all duration-200 hover:translate-x-1">
                        <div class="{{ request()->routeIs('farmers.*') ? 'bg-indigo-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-emerald-500 group-hover:text-white dark:bg-slate-700 dark:text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center transition-all duration-200">
                            <i class="fas fa-users text-sm"></i>
                        </div>
                        <span class="truncate">Farmers</span>
                        @if(request()->routeIs('farmers.*'))
                            <div class="ml-auto">
                                <div class="h-2 w-2 bg-indigo-500 dark:bg-indigo-400 rounded-full animate-pulse"></div>
                            </div>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('loans.index') }}" class="{{ request()->routeIs('loans.*') ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-transparent text-slate-700 hover:text-indigo-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-indigo-400 dark:hover:bg-slate-800' }} group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold border-l-4 transition-all duration-200 hover:translate-x-1">
                        <div class="{{ request()->routeIs('loans.*') ? 'bg-indigo-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-blue-500 group-hover:text-white dark:bg-slate-700 dark:text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center transition-all duration-200">
                            <i class="fas fa-hand-holding-usd text-sm"></i>
                        </div>
                        <span class="truncate">Loans</span>
                        @if(request()->routeIs('loans.*'))
                            <div class="ml-auto">
                                <div class="h-2 w-2 bg-indigo-500 dark:bg-indigo-400 rounded-full animate-pulse"></div>
                            </div>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('purchases.index') }}" class="{{ request()->routeIs('purchases.*') ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-transparent text-slate-700 hover:text-indigo-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-indigo-400 dark:hover:bg-slate-800' }} group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold border-l-4 transition-all duration-200 hover:translate-x-1">
                        <div class="{{ request()->routeIs('purchases.*') ? 'bg-indigo-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-purple-500 group-hover:text-white dark:bg-slate-700 dark:text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center transition-all duration-200">
                            <i class="fas fa-shopping-cart text-sm"></i>
                        </div>
                        <span class="truncate">Purchases</span>
                        @if(request()->routeIs('purchases.*'))
                            <div class="ml-auto">
                                <div class="h-2 w-2 bg-indigo-500 dark:bg-indigo-400 rounded-full animate-pulse"></div>
                            </div>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('sales.index') }}" class="{{ request()->routeIs('sales.*') ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-transparent text-slate-700 hover:text-indigo-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-indigo-400 dark:hover:bg-slate-800' }} group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold border-l-4 transition-all duration-200 hover:translate-x-1">
                        <div class="{{ request()->routeIs('sales.*') ? 'bg-indigo-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-amber-500 group-hover:text-white dark:bg-slate-700 dark:text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center transition-all duration-200">
                            <i class="fas fa-cash-register text-sm"></i>
                        </div>
                        <span class="truncate">Sales</span>
                        @if(request()->routeIs('sales.*'))
                            <div class="ml-auto">
                                <div class="h-2 w-2 bg-indigo-500 dark:bg-indigo-400 rounded-full animate-pulse"></div>
                            </div>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('inventory.index') }}" class="{{ request()->routeIs('inventory.*') ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-transparent text-slate-700 hover:text-indigo-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-indigo-400 dark:hover:bg-slate-800' }} group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold border-l-4 transition-all duration-200 hover:translate-x-1">
                        <div class="{{ request()->routeIs('inventory.*') ? 'bg-indigo-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-teal-500 group-hover:text-white dark:bg-slate-700 dark:text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center transition-all duration-200">
                            <i class="fas fa-warehouse text-sm"></i>
                        </div>
                        <span class="truncate">Inventory</span>
                        @if(request()->routeIs('inventory.*'))
                            <div class="ml-auto">
                                <div class="h-2 w-2 bg-indigo-500 dark:bg-indigo-400 rounded-full animate-pulse"></div>
                            </div>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.*') ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-transparent text-slate-700 hover:text-indigo-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-indigo-400 dark:hover:bg-slate-800' }} group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold border-l-4 transition-all duration-200 hover:translate-x-1">
                        <div class="{{ request()->routeIs('employees.*') ? 'bg-indigo-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-slate-500 group-hover:text-white dark:bg-slate-700 dark:text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center transition-all duration-200">
                            <i class="fas fa-user-tie text-sm"></i>
                        </div>
                        <span class="truncate">Employees</span>
                        @if(request()->routeIs('employees.*'))
                            <div class="ml-auto">
                                <div class="h-2 w-2 bg-indigo-500 dark:bg-indigo-400 rounded-full animate-pulse"></div>
                            </div>
                        @endif
                    </a>
                </li>
            </ul>
        </li>

        <!-- Financial Reports Section -->
        <li>
            <div class="text-xs font-semibold leading-6 text-slate-400 dark:text-slate-500 uppercase tracking-wider">Financial Reports</div>
            <ul role="list" class="-mx-2 mt-3 space-y-1">
                <li>
                    <a href="{{ route('reports.financial') }}" class="{{ request()->routeIs('reports.financial') ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-transparent text-slate-700 hover:text-indigo-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-indigo-400 dark:hover:bg-slate-800' }} group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold border-l-4 transition-all duration-200 hover:translate-x-1">
                        <div class="{{ request()->routeIs('reports.financial') ? 'bg-indigo-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-green-500 group-hover:text-white dark:bg-slate-700 dark:text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center transition-all duration-200">
                            <i class="fas fa-chart-bar text-sm"></i>
                        </div>
                        <span class="truncate">Revenue Reports</span>
                        @if(request()->routeIs('reports.financial'))
                            <div class="ml-auto">
                                <div class="h-2 w-2 bg-indigo-500 dark:bg-indigo-400 rounded-full animate-pulse"></div>
                            </div>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('reports.operational') }}" class="{{ request()->routeIs('reports.operational') ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-transparent text-slate-700 hover:text-indigo-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-indigo-400 dark:hover:bg-slate-800' }} group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold border-l-4 transition-all duration-200 hover:translate-x-1">
                        <div class="{{ request()->routeIs('reports.operational') ? 'bg-indigo-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-indigo-500 group-hover:text-white dark:bg-slate-700 dark:text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center transition-all duration-200">
                            <i class="fas fa-file-alt text-sm"></i>
                        </div>
                        <span class="truncate">Operational Reports</span>
                        @if(request()->routeIs('reports.operational'))
                            <div class="ml-auto">
                                <div class="h-2 w-2 bg-indigo-500 dark:bg-indigo-400 rounded-full animate-pulse"></div>
                            </div>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.index') ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-transparent text-slate-700 hover:text-indigo-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-indigo-400 dark:hover:bg-slate-800' }} group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold border-l-4 transition-all duration-200 hover:translate-x-1">
                        <div class="{{ request()->routeIs('reports.index') ? 'bg-indigo-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-pink-500 group-hover:text-white dark:bg-slate-700 dark:text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center transition-all duration-200">
                            <i class="fas fa-chart-line text-sm"></i>
                        </div>
                        <span class="truncate">Analytics</span>
                        @if(request()->routeIs('reports.index'))
                            <div class="ml-auto">
                                <div class="h-2 w-2 bg-indigo-500 dark:bg-indigo-400 rounded-full animate-pulse"></div>
                            </div>
                        @endif
                    </a>
                </li>
            </ul>
        </li>

        <!-- System Section -->
        <li>
            <div class="text-xs font-semibold leading-6 text-slate-400 dark:text-slate-500 uppercase tracking-wider">System</div>
            <ul role="list" class="-mx-2 mt-3 space-y-1">
                <li>
                    <a href="{{ route('branches.index') }}" class="{{ request()->routeIs('branches.*') ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-transparent text-slate-700 hover:text-indigo-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-indigo-400 dark:hover:bg-slate-800' }} group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold border-l-4 transition-all duration-200 hover:translate-x-1">
                        <div class="{{ request()->routeIs('branches.*') ? 'bg-indigo-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-blue-500 group-hover:text-white dark:bg-slate-700 dark:text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center transition-all duration-200">
                            <i class="fas fa-building text-sm"></i>
                        </div>
                        <span class="truncate">Branches</span>
                        @if(request()->routeIs('branches.*'))
                            <div class="ml-auto">
                                <div class="h-2 w-2 bg-indigo-500 dark:bg-indigo-400 rounded-full animate-pulse"></div>
                            </div>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-transparent text-slate-700 hover:text-indigo-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-indigo-400 dark:hover:bg-slate-800' }} group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold border-l-4 transition-all duration-200 hover:translate-x-1">
                        <div class="{{ request()->routeIs('settings.*') ? 'bg-indigo-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-gray-500 group-hover:text-white dark:bg-slate-700 dark:text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center transition-all duration-200">
                            <i class="fas fa-cog text-sm"></i>
                        </div>
                        <span class="truncate">Settings</span>
                        @if(request()->routeIs('settings.*'))
                            <div class="ml-auto">
                                <div class="h-2 w-2 bg-indigo-500 dark:bg-indigo-400 rounded-full animate-pulse"></div>
                            </div>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-transparent text-slate-700 hover:text-indigo-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-indigo-400 dark:hover:bg-slate-800' }} group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold border-l-4 transition-all duration-200 hover:translate-x-1">
                        <div class="{{ request()->routeIs('users.*') ? 'bg-indigo-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-violet-500 group-hover:text-white dark:bg-slate-700 dark:text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center transition-all duration-200">
                            <i class="fas fa-users-cog text-sm"></i>
                        </div>
                        <span class="truncate">User Management</span>
                        @if(request()->routeIs('users.*'))
                            <div class="ml-auto">
                                <div class="h-2 w-2 bg-indigo-500 dark:bg-indigo-400 rounded-full animate-pulse"></div>
                            </div>
                        @endif
                    </a>
                </li>
            </ul>
        </li>

        <!-- Footer -->
        <li class="mt-auto">
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 rounded-2xl p-4 border border-indigo-100 dark:border-indigo-800">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                        <i class="fas fa-question-circle text-white"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100">Need help?</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Contact support team</p>
                    </div>
                </div>
            </div>
        </li>
    </ul>
</nav>