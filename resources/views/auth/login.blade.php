<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ config('app.name', 'Agricultural Business') }} :: Login</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="{{ config('app.description', 'Agricultural Business Management System') }}">
    <meta name="author" content="Agricultural Business">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Nunito', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #16a34a 0%, #047857 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
            font-size: 14px;
        }
        
        .wrapper {
            min-height: 100vh;
            position: relative;
        }
        
        .vertical-align-wrap {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .auth-main {
            width: 100%;
            max-width: 400px;
        }
        
        .auth-box {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        
        .top {
            background: linear-gradient(135deg, #16a34a, #047857);
            color: white;
            text-align: center;
            padding: 40px 30px;
            position: relative;
        }
        
        .top::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 20px;
            background: linear-gradient(135deg, #16a34a, #047857);
            border-radius: 0 0 50% 50%;
        }
        
        .logo-icon {
            font-size: 48px;
            margin-bottom: 15px;
            color: white;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 5px 0;
            text-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }
        
        .logo-subtitle {
            font-size: 14px;
            opacity: 0.9;
            margin: 0;
            font-weight: 300;
        }
        
        .card {
            background: white;
            margin-top: -10px;
            border-radius: 0 0 10px 10px;
            position: relative;
            z-index: 2;
        }
        
        .header {
            text-align: center;
            padding: 30px 30px 10px;
        }
        
        .header .lead {
            font-size: 18px;
            color: #374151;
            font-weight: 600;
            margin: 0;
        }
        
        .body {
            padding: 20px 30px 40px;
        }
        
        .form-auth-small .form-group {
            margin-bottom: 20px;
            position: relative;
        }
        
        .input-group {
            position: relative;
            display: flex;
            align-items: stretch;
        }
        
        .input-group-addon {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9fafb;
            border: 1px solid #d1d5db;
            border-right: none;
            border-radius: 8px 0 0 8px;
            padding: 0 12px;
            color: #6b7280;
            min-width: 45px;
        }
        
        .form-control {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #d1d5db;
            border-radius: 0 8px 8px 0;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
            color: #374151;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1);
        }
        
        .form-control.is-invalid {
            border-color: #ef4444;
        }
        
        .input-group .form-control:first-child {
            border-radius: 8px 0 0 8px;
            border-right: none;
        }
        
        .input-group .form-control:last-child {
            border-radius: 0 8px 8px 0;
        }
        
        .password-toggle {
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f9fafb;
            border: 1px solid #d1d5db;
            border-left: none;
            border-radius: 0 8px 8px 0;
        }
        
        .password-toggle:hover {
            background: #e5e7eb;
            color: #16a34a;
        }
        
        .fancy-checkbox {
            display: flex;
            align-items: center;
            cursor: pointer;
            margin: 15px 0;
        }
        
        .fancy-checkbox input[type="checkbox"] {
            margin-right: 8px;
            accent-color: #16a34a;
        }
        
        .fancy-checkbox span {
            font-size: 14px;
            color: #6b7280;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #16a34a, #047857);
            color: white;
            box-shadow: 0 4px 15px rgba(22, 163, 74, 0.2);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #15803d, #065f46);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(22, 163, 74, 0.3);
        }
        
        .btn-lg {
            padding: 15px 30px;
            font-size: 16px;
        }
        
        .btn-block {
            width: 100%;
        }
        
        .bottom {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }
        
        .helper-text {
            display: block;
            margin-bottom: 10px;
        }
        
        .bottom a {
            color: #16a34a;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .bottom a:hover {
            color: #047857;
            text-decoration: underline;
        }
        
        .bottom span {
            font-size: 13px;
            color: #6b7280;
        }
        
        .invalid-feedback {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: #ef4444;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid transparent;
        }
        
        .alert-success {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }
        
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
        
        .mr-2 {
            margin-right: 8px;
        }
        
        /* Responsive Design */
        @media (max-width: 480px) {
            .auth-box {
                margin: 10px;
                border-radius: 15px;
            }
            
            .top {
                padding: 30px 20px;
            }
            
            .logo-text {
                font-size: 20px;
            }
            
            .body, .header {
                padding-left: 20px;
                padding-right: 20px;
            }
        }
        
        /* Animation */
        .auth-box {
            animation: slideInUp 0.6s ease-out;
        }
        
        @keyframes slideInUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>

<body class="font-nunito">
    <!-- WRAPPER -->
    <div class="wrapper">
        <div class="vertical-align-wrap">
            <div class="auth-main">
                <div class="auth-box">
                    <!-- Logo Section -->
                    <div class="top">
                        <div class="logo-container">
                            <i class="fas fa-seedling logo-icon"></i>
                            <h3 class="logo-text">Agricultural Business</h3>
                            <p class="logo-subtitle">Management System</p>
                        </div>
                    </div>
                    
                    <!-- Auth Card -->
                    <div class="card">
                        <div class="header">
                            <p class="lead">Login to your account</p>
                        </div>
                        
                        <div class="body">
                            <!-- Session Status -->
                            @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    <strong>{{ session('status') }}</strong>
                                </div>
                            @endif

                            <form class="form-auth-small" method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }">
                                @csrf
                                
                                <!-- Email Field -->
                                <div class="form-group">
                                    <label for="signin-email" class="control-label sr-only">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                            <i class="fas fa-envelope"></i>
                                        </span>
                                        <input type="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               id="signin-email" 
                                               name="email"
                                               value="{{ old('email') }}" 
                                               placeholder="Email"
                                               required 
                                               autofocus
                                               autocomplete="username">
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Password Field -->
                                <div class="form-group">
                                    <label for="signin-password" class="control-label sr-only">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                            <i class="fas fa-lock"></i>
                                        </span>
                                        <input x-bind:type="showPassword ? 'text' : 'password'" 
                                               class="form-control @error('password') is-invalid @enderror" 
                                               id="signin-password" 
                                               name="password"
                                               placeholder="Password"
                                               required
                                               autocomplete="current-password">
                                        <span class="input-group-addon password-toggle" x-on:click="showPassword = !showPassword">
                                            <i class="fas fa-eye" x-show="!showPassword"></i>
                                            <i class="fas fa-eye-slash" x-show="showPassword" style="display: none;"></i>
                                        </span>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Remember Me -->
                                <div class="form-group clearfix">
                                    <label class="fancy-checkbox element-left">
                                        <input type="checkbox" name="remember" id="remember_me">
                                        <span>Remember me</span>
                                    </label>								
                                </div>
                                
                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-primary btn-lg btn-block">
                                    <i class="fas fa-sign-in-alt mr-2"></i>
                                    LOGIN
                                </button>
                                
                                <!-- Footer Links -->
                                <div class="bottom">
                                    @if (Route::has('password.request'))
                                        <span class="helper-text m-b-10">
                                            <i class="fas fa-lock"></i> 
                                            <a href="{{ route('password.request') }}">Forgot password?</a>
                                        </span>
                                    @endif
                                    <span>Need an account? <strong>Contact your administrator</strong></span>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END WRAPPER -->
</body>
</html>