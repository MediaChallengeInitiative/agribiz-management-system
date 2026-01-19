<!-- Header -->
<header class="sticky top-0 z-40 lg:mx-0 lg:px-0 bg-white/95 dark:bg-slate-900/95 backdrop-blur supports-[backdrop-filter]:bg-white/60 supports-[backdrop-filter]:dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-700">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <!-- Mobile menu button -->
            <div class="flex items-center lg:hidden">
                <button 
                    type="button"
                    @click="sidebarOpen = true"
                    class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl text-slate-500 hover:text-slate-600 dark:text-slate-400 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200"
                >
                    <span class="absolute -inset-0.5"></span>
                    <span class="sr-only">Open sidebar</span>
                    <i class="fas fa-bars h-5 w-5"></i>
                </button>
            </div>

            <!-- Logo (Mobile) -->
            <div class="flex items-center lg:hidden">
                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                    <i class="fas fa-seedling text-white text-sm"></i>
                </div>
                <span class="ml-2 text-lg font-bold text-slate-900 dark:text-slate-100">AgriBusiness</span>
            </div>

            <!-- Search -->
            <div class="flex flex-1 justify-center px-2 lg:ml-6 lg:justify-start">
                <div class="w-full max-w-lg lg:max-w-xs">
                    <label for="search" class="sr-only">Search</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="fas fa-search h-4 w-4 text-slate-400"></i>
                        </div>
                        <input 
                            id="search" 
                            name="search" 
                            class="block w-full rounded-xl border-0 bg-white/80 dark:bg-slate-800/80 py-2.5 pl-10 pr-3 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-0 sm:text-sm transition-all duration-200" 
                            placeholder="Search farmers, loans, sales..." 
                            type="search"
                            autocomplete="off"
                        >
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                            <kbd class="inline-flex items-center rounded border border-slate-200 dark:border-slate-600 px-1.5 font-sans text-xs text-slate-400">⌘K</kbd>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right side menu -->
            <div class="flex items-center gap-x-3">
                <!-- Dark mode toggle -->
                <button 
                    @click="darkMode = !darkMode"
                    class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl text-slate-500 hover:text-slate-600 dark:text-slate-400 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200"
                >
                    <span class="sr-only">Toggle dark mode</span>
                    <i x-show="!darkMode" class="fas fa-moon h-4 w-4"></i>
                    <i x-show="darkMode" class="fas fa-sun h-4 w-4"></i>
                </button>

                <!-- Notifications -->
                <div class="relative" x-data="{ open: false }">
                    <button 
                        type="button"
                        @click="open = !open"
                        class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl text-slate-500 hover:text-slate-600 dark:text-slate-400 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200"
                    >
                        <span class="sr-only">View notifications</span>
                        <i class="fas fa-bell h-4 w-4"></i>
                        <!-- Notification badge -->
                        <span class="absolute -top-1 -right-1 h-4 w-4 rounded-full bg-red-500 flex items-center justify-center text-[10px] font-medium text-white">3</span>
                    </button>

                    <!-- Notification dropdown -->
                    <div 
                        x-show="open"
                        @click.outside="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        style="display: none;"
                        class="absolute right-0 z-20 mt-3 w-80 origin-top-right rounded-2xl bg-white dark:bg-slate-800 py-2 shadow-xl ring-1 ring-slate-900/5 dark:ring-slate-100/5"
                    >
                        <!-- Notification header -->
                        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Notifications</h3>
                                <button class="text-xs text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 font-medium">
                                    Mark all as read
                                </button>
                            </div>
                        </div>

                        <!-- Notifications list -->
                        <div class="max-h-80 overflow-y-auto">
                            <a href="#" class="block px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                                <div class="flex items-start">
                                    <div class="h-8 w-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-hand-holding-usd text-blue-600 dark:text-blue-400 text-xs"></i>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <p class="text-sm text-slate-900 dark:text-slate-100">New loan application submitted</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">John Mukasa - UGX 500,000</p>
                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">2 minutes ago</p>
                                    </div>
                                </div>
                            </a>

                            <a href="#" class="block px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                                <div class="flex items-start">
                                    <div class="h-8 w-8 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-cash-register text-green-600 dark:text-green-400 text-xs"></i>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <p class="text-sm text-slate-900 dark:text-slate-100">Large sale recorded</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">Coffee beans - UGX 2,500,000</p>
                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">1 hour ago</p>
                                    </div>
                                </div>
                            </a>

                            <a href="#" class="block px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                                <div class="flex items-start">
                                    <div class="h-8 w-8 rounded-lg bg-red-100 dark:bg-red-900/30 flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-xs"></i>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <p class="text-sm text-slate-900 dark:text-slate-100">Overdue loan payment</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">Mary Nakato - 15 days overdue</p>
                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">3 hours ago</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- View all link -->
                        <div class="border-t border-slate-100 dark:border-slate-700 px-4 py-2">
                            <a href="#" class="block text-center text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 font-medium">
                                View all notifications
                            </a>
                        </div>
                    </div>
                </div>

                <!-- User menu -->
                <div class="relative" x-data="{ open: false }">
                    <button 
                        type="button"
                        @click="open = !open"
                        class="flex items-center text-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200"
                    >
                        <span class="sr-only">Open user menu</span>
                        <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                            <span class="text-white font-semibold text-sm">
                                {{ substr(auth()->user()->name ?? 'Admin', 0, 1) }}
                            </span>
                        </div>
                        <div class="ml-3 text-left hidden sm:block">
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ auth()->user()->name ?? 'Admin User' }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ auth()->user()->email ?? 'admin@agribusiness.com' }}</p>
                        </div>
                        <i class="fas fa-chevron-down h-3 w-3 text-slate-400 ml-2 hidden sm:block"></i>
                    </button>

                    <!-- User dropdown -->
                    <div 
                        x-show="open"
                        @click.outside="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        style="display: none;"
                        class="absolute right-0 z-20 mt-3 w-56 origin-top-right rounded-2xl bg-white dark:bg-slate-800 py-2 shadow-xl ring-1 ring-slate-900/5 dark:ring-slate-100/5"
                    >
                        <a href="#" class="flex items-center px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                            <i class="fas fa-user h-4 w-4 text-slate-400 mr-3"></i>
                            Your Profile
                        </a>
                        <a href="#" class="flex items-center px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                            <i class="fas fa-cog h-4 w-4 text-slate-400 mr-3"></i>
                            Settings
                        </a>
                        <a href="#" class="flex items-center px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                            <i class="fas fa-question-circle h-4 w-4 text-slate-400 mr-3"></i>
                            Help & Support
                        </a>
                        
                        <div class="my-2 border-t border-slate-100 dark:border-slate-700"></div>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center w-full px-4 py-3 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors duration-200">
                                <i class="fas fa-sign-out-alt h-4 w-4 mr-3"></i>
                                Sign out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>