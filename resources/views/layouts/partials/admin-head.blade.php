<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="@yield('meta_description', 'AgriBusiness Management System - Comprehensive agricultural business management solution')">
<meta name="author" content="@yield('meta_author', 'AgriBusiness Management System')">
<meta name="keywords" content="@yield('meta_keywords', 'agriculture, farming, business management, loans, inventory, sales')">
<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

<title>@yield('title', 'Dashboard') - {{ config('app.name', 'AgriBusiness') }}</title>

<!-- SEO Meta Tags -->
<meta property="og:title" content="@yield('og_title', 'AgriBusiness Management Dashboard')">
<meta property="og:description" content="@yield('og_description', 'Comprehensive agricultural business management solution')">
<meta property="og:image" content="@yield('og_image', asset('images/og-image.jpg'))">
<meta property="og:url" content="{{ url()->current() }}">
<meta name="twitter:card" content="summary_large_image">

<!-- jQuery (Load early) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&family=nunito:300,400,500,600,700,800,900&display=swap" rel="stylesheet">

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Laravel Vite Assets -->
@vite(['resources/css/app.css', 'resources/js/app.js'])

<!-- Custom Admin Styles -->
<style>
:root {
    --primary-color: #4f46e5;
    --secondary-color: #6366f1;
    --success-color: #10b981;
    --danger-color: #ef4444;
    --warning-color: #f59e0b;
    --info-color: #3b82f6;
    --dark-color: #1f2937;
    --light-color: #f8fafc;
    --sidebar-bg: #1e293b;
    --sidebar-text: #cbd5e1;
    --sidebar-active: var(--primary-color);
}

body {
    font-family: 'Inter', 'Nunito', sans-serif;
    background-color: #f1f5f9;
    color: #334155;
    font-size: 14px;
    line-height: 1.5;
}

.font-nunito {
    font-family: 'Nunito', sans-serif;
}

/* Page Loader */
.page-loader-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(8px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: opacity 0.3s ease;
}

.loader {
    text-align: center;
    color: var(--primary-color);
}

.loader p {
    margin-top: 1rem;
    font-weight: 500;
    color: #64748b;
}

/* Sidebar Styles */
#wrapper {
    position: relative;
    width: 100%;
    min-height: 100vh;
}

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 280px;
    height: 100vh;
    background: linear-gradient(180deg, var(--sidebar-bg) 0%, #334155 100%);
    z-index: 1000;
    transition: transform 0.3s ease;
    overflow-y: auto;
}

.sidebar-brand {
    padding: 1.5rem;
    border-bottom: 1px solid rgba(203, 213, 225, 0.1);
}

.sidebar-menu {
    padding: 1rem 0;
}

.sidebar-menu .menu-item {
    margin: 0.25rem 1rem;
}

.sidebar-menu .menu-link {
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    color: var(--sidebar-text);
    text-decoration: none;
    border-radius: 0.75rem;
    transition: all 0.2s ease;
    font-weight: 500;
    gap: 0.75rem;
}

.sidebar-menu .menu-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    transform: translateX(4px);
}

.sidebar-menu .menu-link.active {
    background: linear-gradient(135deg, var(--sidebar-active), var(--secondary-color));
    color: white;
    box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
}

.sidebar-menu .menu-icon {
    width: 20px;
    text-align: center;
    font-size: 1rem;
}

/* Main Content */
#main-content {
    margin-left: 280px;
    min-height: 100vh;
    padding: 0;
    transition: margin-left 0.3s ease;
}

/* Navbar */
.navbar {
    background: white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    border-bottom: 1px solid #e2e8f0;
    padding: 1rem 2rem;
    margin-bottom: 0;
}

/* Cards */
.card {
    border: none;
    border-radius: 1rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.card-header {
    background: white;
    border-bottom: 1px solid #e2e8f0;
    border-radius: 1rem 1rem 0 0 !important;
    padding: 1.5rem;
    font-weight: 600;
    color: #1e293b;
}

.card-body {
    padding: 1.5rem;
}

/* Stats Cards */
.stats-card {
    background: linear-gradient(135deg, var(--bg-color) 0%, var(--bg-color-dark) 100%);
    border-radius: 1rem;
    padding: 1.5rem;
    color: white;
    min-height: 140px;
    display: flex;
    align-items: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: none;
}

.stats-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.stats-card .stats-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-right: 1rem;
}

.stats-card h2 {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
    color: white;
}

.stats-card p {
    color: rgba(255, 255, 255, 0.9);
    margin: 0;
    font-weight: 500;
    font-size: 0.9rem;
}

.stats-card small {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.8rem;
}

/* Buttons */
.btn {
    border-radius: 0.75rem;
    font-weight: 500;
    padding: 0.75rem 1.5rem;
    transition: all 0.2s ease;
    border: none;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
}

.btn-success {
    background: linear-gradient(135deg, var(--success-color), #059669);
    color: white;
}

.btn-danger {
    background: linear-gradient(135deg, var(--danger-color), #dc2626);
    color: white;
}

.btn-warning {
    background: linear-gradient(135deg, var(--warning-color), #d97706);
    color: white;
}

.btn-info {
    background: linear-gradient(135deg, var(--info-color), #2563eb);
    color: white;
}

/* Tables */
.table {
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.table thead th {
    background: #f8fafc;
    border: none;
    color: #475569;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.05em;
    padding: 1rem;
}

.table tbody tr:hover {
    background: #f8fafc;
}

/* Forms */
.form-control {
    border-radius: 0.75rem;
    border: 2px solid #e2e8f0;
    padding: 0.75rem 1rem;
    transition: all 0.2s ease;
}

.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.form-label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
}

/* Badges */
.badge {
    padding: 0.5rem 1rem;
    border-radius: 0.75rem;
    font-weight: 500;
    font-size: 0.75rem;
}

/* Quick Actions Bar */
.right_icon_bar {
    position: fixed;
    top: 50%;
    right: 0;
    transform: translateY(-50%);
    z-index: 999;
    background: white;
    border-radius: 1rem 0 0 1rem;
    box-shadow: -4px 0 15px rgba(0, 0, 0, 0.1);
    padding: 0.5rem;
}

.right_icon_bar ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.right_icon_bar li {
    margin: 0.25rem 0;
}

.right_icon_bar a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: #f1f5f9;
    color: #64748b;
    text-decoration: none;
    border-radius: 0.5rem;
    transition: all 0.2s ease;
}

.right_icon_bar a:hover {
    background: var(--primary-color);
    color: white;
    transform: scale(1.1);
}

/* Page Header */
.block-header {
    padding: 2rem 0;
    margin-bottom: 2rem;
}

.block-header h2 {
    color: #1e293b;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
}

.breadcrumb-item {
    color: #64748b;
}

.breadcrumb-item.active {
    color: var(--primary-color);
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
    }
    
    .sidebar.show {
        transform: translateX(0);
    }
    
    #main-content {
        margin-left: 0;
    }
    
    .right_icon_bar {
        display: none;
    }
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    [data-theme="auto"] {
        --bg-color: #1e293b;
        --text-color: #f1f5f9;
    }
}

/* Animation for loading */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.card, .stats-card {
    animation: fadeIn 0.6s ease-out;
}

/* Custom scrollbar */
.sidebar::-webkit-scrollbar {
    width: 6px;
}

.sidebar::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 3px;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.3);
}
</style>

<!-- Page-specific CSS -->
@stack('styles')

<!-- Global CSRF Error Handling -->
<script>
// Set up CSRF token for jQuery AJAX requests
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Global error handler for CSRF token expired
$(document).ajaxError(function(event, xhr, settings) {
    if (xhr.status === 419) {
        // CSRF token expired
        Swal.fire({
            title: 'Session Expired',
            text: 'Your session has expired for security reasons. Please refresh the page to continue.',
            icon: 'warning',
            confirmButtonText: 'Refresh Page',
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.reload();
            }
        });
    }
});

// Hide page loader when everything is loaded
window.addEventListener('load', function() {
    const loader = document.querySelector('.page-loader-wrapper');
    if (loader) {
        loader.style.opacity = '0';
        setTimeout(() => {
            loader.style.display = 'none';
        }, 300);
    }
});

// Handle form submission errors (including 419)
document.addEventListener('DOMContentLoaded', function() {
    // Add timestamp to detect stale forms
    document.addEventListener('submit', function(event) {
        const form = event.target;
        if (form.method.toUpperCase() === 'POST') {
            const timestampInput = document.createElement('input');
            timestampInput.type = 'hidden';
            timestampInput.name = '_timestamp';
            timestampInput.value = Date.now();
            form.appendChild(timestampInput);
        }
    });
});
</script>
</head>