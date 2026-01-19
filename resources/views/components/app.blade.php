<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: $persist(false), sidebarOpen: false }" x-bind:class="{ 'dark': darkMode }" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' - ' : '' }}{{ config('app.name', 'AgriBusiness') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- FontAwesome Pro -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js with Persist Plugin -->
    <script defer src="https://unpkg.com/@alpinejs/persist@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('styles')
</head>
<body class="h-full bg-slate-50 dark:bg-slate-900 font-inter antialiased transition-colors duration-300">
    <div class="min-h-full">
        <!-- Sidebar -->
        @include('layouts.partials.sidebar')

        <!-- Main Content Wrapper -->
        <div class="lg:pl-72">
            <!-- Header -->
            @include('layouts.partials.header')

            <!-- Main Content -->
            <main class="py-6 lg:py-8">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    @if(isset($header))
                        <!-- Page Header -->
                        <div class="mb-8">
                            {{ $header }}
                        </div>
                    @endif

                    <!-- Content -->
                    {{ $slot }}
                </div>
            </main>
        </div>

        <!-- Mobile Bottom Navigation -->
        @include('layouts.partials.mobile-nav')

        <!-- Toast Notifications -->
        <div 
            x-data="{ 
                notifications: [],
                addNotification(message, type = 'info', duration = 5000) {
                    const id = Date.now();
                    this.notifications.push({ id, message, type, duration });
                    if (duration > 0) {
                        setTimeout(() => this.removeNotification(id), duration);
                    }
                },
                removeNotification(id) {
                    this.notifications = this.notifications.filter(n => n.id !== id);
                }
            }"
            x-on:notify.window="addNotification($event.detail.message, $event.detail.type || 'info', $event.detail.duration || 5000)"
            class="fixed inset-0 z-50 flex flex-col items-end justify-end px-4 py-6 pointer-events-none sm:p-6"
        >
            <template x-for="notification in notifications" :key="notification.id">
                <div 
                    x-show="true"
                    x-transition:enter="transform ease-out duration-300 transition"
                    x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                    x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="pointer-events-auto w-full max-w-sm overflow-hidden rounded-2xl bg-white dark:bg-slate-800 shadow-lg ring-1 ring-black ring-opacity-5 dark:ring-white dark:ring-opacity-10 mb-4"
                >
                    <div class="p-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div x-show="notification.type === 'success'" class="h-6 w-6 text-green-400">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div x-show="notification.type === 'error'" class="h-6 w-6 text-red-400">
                                    <i class="fas fa-exclamation-circle"></i>
                                </div>
                                <div x-show="notification.type === 'warning'" class="h-6 w-6 text-amber-400">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div x-show="notification.type === 'info'" class="h-6 w-6 text-blue-400">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                            </div>
                            <div class="ml-3 w-0 flex-1 pt-0.5">
                                <p class="text-sm font-medium text-slate-900 dark:text-slate-100" x-text="notification.message"></p>
                            </div>
                            <div class="ml-4 flex-shrink-0 flex">
                                <button 
                                    @click="removeNotification(notification.id)"
                                    class="bg-white dark:bg-slate-800 rounded-md inline-flex text-slate-400 hover:text-slate-500 dark:hover:text-slate-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                >
                                    <span class="sr-only">Close</span>
                                    <i class="fas fa-times h-5 w-5"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    @stack('scripts')
</body>
</html>