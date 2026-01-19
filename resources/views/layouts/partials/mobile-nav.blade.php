<!-- Mobile Bottom Navigation -->
<nav class="fixed inset-x-0 bottom-0 z-50 lg:hidden bg-white/95 dark:bg-slate-900/95 backdrop-blur supports-[backdrop-filter]:bg-white/80 supports-[backdrop-filter]:dark:bg-slate-900/80 border-t border-slate-200 dark:border-slate-700">
    <div class="mx-auto max-w-md px-1">
        <div class="flex justify-around">
            <!-- Dashboard -->
            <a 
                href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'text-indigo-600 dark:text-indigo-400' : 'text-slate-500 dark:text-slate-400 hover:text-slate-600 dark:hover:text-slate-300' }} flex flex-col items-center py-2 px-2 text-xs font-medium transition-colors duration-200"
            >
                <div class="{{ request()->routeIs('dashboard') ? 'bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'text-slate-400' }} h-8 w-8 rounded-lg flex items-center justify-center mb-1 transition-colors duration-200">
                    <i class="fas fa-chart-pie text-sm"></i>
                </div>
                <span class="truncate">Dashboard</span>
            </a>

            <!-- Farmers -->
            <a 
                href="#"
                class="text-slate-500 dark:text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 flex flex-col items-center py-2 px-2 text-xs font-medium transition-colors duration-200"
            >
                <div class="text-slate-400 h-8 w-8 rounded-lg flex items-center justify-center mb-1 transition-colors duration-200 relative">
                    <i class="fas fa-users text-sm"></i>
                    <span class="absolute -top-1 -right-1 h-3 w-3 bg-emerald-500 rounded-full text-[8px] text-white font-bold flex items-center justify-center">
                        <span class="sr-only">150 farmers</span>
                    </span>
                </div>
                <span class="truncate">Farmers</span>
            </a>

            <!-- Loans -->
            <a 
                href="#"
                class="text-slate-500 dark:text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 flex flex-col items-center py-2 px-2 text-xs font-medium transition-colors duration-200"
            >
                <div class="text-slate-400 h-8 w-8 rounded-lg flex items-center justify-center mb-1 transition-colors duration-200 relative">
                    <i class="fas fa-hand-holding-usd text-sm"></i>
                    <span class="absolute -top-1 -right-1 h-3 w-3 bg-red-500 rounded-full text-[8px] text-white font-bold flex items-center justify-center">
                        !
                    </span>
                </div>
                <span class="truncate">Loans</span>
            </a>

            <!-- Sales -->
            <a 
                href="#"
                class="text-slate-500 dark:text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 flex flex-col items-center py-2 px-2 text-xs font-medium transition-colors duration-200"
            >
                <div class="text-slate-400 h-8 w-8 rounded-lg flex items-center justify-center mb-1 transition-colors duration-200">
                    <i class="fas fa-cash-register text-sm"></i>
                </div>
                <span class="truncate">Sales</span>
            </a>

            <!-- More menu -->
            <div class="relative" x-data="{ open: false }">
                <button 
                    @click="open = !open"
                    class="text-slate-500 dark:text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 flex flex-col items-center py-2 px-2 text-xs font-medium transition-colors duration-200"
                >
                    <div class="text-slate-400 h-8 w-8 rounded-lg flex items-center justify-center mb-1 transition-colors duration-200">
                        <i class="fas fa-ellipsis-h text-sm"></i>
                    </div>
                    <span class="truncate">More</span>
                </button>

                <!-- More menu dropdown -->
                <div 
                    x-show="open"
                    @click.outside="open = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                    style="display: none;"
                    class="absolute bottom-full right-0 mb-2 w-48 origin-bottom-right rounded-2xl bg-white dark:bg-slate-800 py-2 shadow-xl ring-1 ring-slate-900/5 dark:ring-slate-100/5"
                >
                    <a href="#" class="flex items-center px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                        <i class="fas fa-shopping-cart h-4 w-4 text-slate-400 mr-3"></i>
                        Purchases
                    </a>
                    <a href="#" class="flex items-center px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                        <i class="fas fa-warehouse h-4 w-4 text-slate-400 mr-3"></i>
                        Inventory
                    </a>
                    <a href="#" class="flex items-center px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                        <i class="fas fa-user-tie h-4 w-4 text-slate-400 mr-3"></i>
                        Employees
                    </a>
                    <a href="#" class="flex items-center px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                        <i class="fas fa-chart-bar h-4 w-4 text-slate-400 mr-3"></i>
                        Reports
                    </a>
                    <a href="#" class="flex items-center px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                        <i class="fas fa-building h-4 w-4 text-slate-400 mr-3"></i>
                        Branches
                    </a>
                    <a href="#" class="flex items-center px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                        <i class="fas fa-cog h-4 w-4 text-slate-400 mr-3"></i>
                        Settings
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Add bottom padding to body to account for fixed mobile nav -->
<div class="lg:hidden h-20"></div>