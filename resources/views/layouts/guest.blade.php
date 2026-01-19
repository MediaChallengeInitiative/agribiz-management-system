<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Ensure proper font loading -->
    <style>
        body {
            font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            font-feature-settings: 'cv11', 'ss01';
            font-variant-ligatures: contextual;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', 'Inter', sans-serif;
            font-weight: 600;
        }
        
        .font-display {
            font-family: 'Poppins', sans-serif;
        }
    </style>
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .animated-bg {
            background: linear-gradient(-45deg, #667eea, #764ba2, #f093fb, #f5576c, #4facfe, #00f2fe);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }
        
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .glass-effect {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .slide-in-left {
            animation: slideInLeft 1s ease-out;
        }
        
        .slide-in-right {
            animation: slideInRight 1s ease-out 0.2s both;
        }
        
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .pulse-glow {
            box-shadow: 0 0 0 0 rgba(103, 126, 234, 0.7);
            animation: pulse-glow 2s infinite;
        }
        
        @keyframes pulse-glow {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(103, 126, 234, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(103, 126, 234, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(103, 126, 234, 0); }
        }
    </style>
</head>

<body class="h-full font-sans antialiased">
    <div class="min-h-full animated-bg flex">
        <!-- Left Panel - Branding -->
        <div class="hidden lg:flex lg:flex-1 lg:flex-col lg:justify-center lg:px-20 slide-in-left">
            <div class="mx-auto w-full max-w-md">
                <div class="text-center mb-8">
                    <div class="floating">
                        <div class="mx-auto h-24 w-24 bg-white/20 backdrop-blur-lg rounded-full flex items-center justify-center mb-6 pulse-glow">
                            <i class="fas fa-seedling text-4xl text-white"></i>
                        </div>
                    </div>
                    
                    <h1 class="text-4xl font-bold text-white mb-4">
                        Agricultural Business
                        <span class="block bg-linear-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent">
                            Management System
                        </span>
                    </h1>
                    
                    <p class="text-xl text-white/90 font-light leading-relaxed">
                        Streamline your agricultural operations with our comprehensive management platform
                    </p>
                </div>
                
                <div class="space-y-6 text-white/80">
                    <div class="flex items-center space-x-4">
                        <div class="shrink-0">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/20 backdrop-blur-sm">
                                <i class="fas fa-chart-bar text-lg text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="font-medium">Complete Analytics</h3>
                            <p class="text-sm text-white/70">Real-time insights into your operations</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="shrink-0">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/20 backdrop-blur-sm">
                                <i class="fas fa-dollar-sign text-lg text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="font-medium">Financial Management</h3>
                            <p class="text-sm text-white/70">Track expenses, loans, and revenue</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="shrink-0">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/20 backdrop-blur-sm">
                                <i class="fas fa-users text-lg text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="font-medium">Team Collaboration</h3>
                            <p class="text-sm text-white/70">Coordinate with farmers and staff</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel - Content -->
        <div class="flex flex-1 flex-col justify-center px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24 slide-in-right">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                <div class="glass-effect rounded-2xl p-8 shadow-2xl">
                    <!-- Mobile Logo -->
                    <div class="text-center lg:hidden mb-8">
                        <div class="mx-auto h-16 w-16 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-seedling text-2xl text-white"></i>
                        </div>
                        <h2 class="text-xl font-bold text-gray-800">Agricultural Business</h2>
                    </div>

                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>

    <script>
        // Password toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.querySelector('.password-toggle');
            
            if (toggleButton && passwordInput) {
                toggleButton.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    
                    // Update icon
                    const icon = this.querySelector('svg');
                    if (type === 'password') {
                        icon.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        `;
                    } else {
                        icon.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21" />
                        `;
                    }
                });
            }
        });
    </script>
</body>
</html>
