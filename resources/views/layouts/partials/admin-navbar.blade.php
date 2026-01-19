<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top" style="margin-left: 280px; z-index: 998;">
    <div class="container-fluid">
        <!-- Mobile Toggle Button -->
        <button class="btn btn-outline-secondary d-lg-none me-3" type="button" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Page Title (Dynamic based on route) -->
        <div class="navbar-brand fw-bold text-dark mb-0 d-none d-md-block">
            @php
                $routeName = request()->route()->getName();
                $pageTitle = 'Dashboard';
                
                if (str_contains($routeName, 'farmers')) {
                    $pageTitle = 'Farmers Management';
                } elseif (str_contains($routeName, 'loans')) {
                    $pageTitle = 'Loans Management';
                } elseif (str_contains($routeName, 'purchases')) {
                    $pageTitle = 'Purchases';
                } elseif (str_contains($routeName, 'sales')) {
                    $pageTitle = 'Sales';
                } elseif (str_contains($routeName, 'inventory')) {
                    $pageTitle = 'Inventory';
                } elseif (str_contains($routeName, 'employees')) {
                    $pageTitle = 'Employees';
                } elseif (str_contains($routeName, 'salary-payments')) {
                    $pageTitle = 'Salary Payments';
                } elseif (str_contains($routeName, 'reports')) {
                    $pageTitle = 'Reports & Analytics';
                } elseif (str_contains($routeName, 'users')) {
                    $pageTitle = 'User Management';
                } elseif (str_contains($routeName, 'branches')) {
                    $pageTitle = 'Branch Management';
                } elseif (str_contains($routeName, 'settings')) {
                    $pageTitle = 'Settings';
                }
            @endphp
            {{ $pageTitle }}
        </div>

        <!-- Search Bar -->
        <form class="d-flex mx-auto" style="max-width: 400px;">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                    <i class="fas fa-search text-muted"></i>
                </span>
                <input class="form-control border-start-0 ps-0" type="search" placeholder="Search farmers, loans, transactions..." aria-label="Search">
            </div>
        </form>

        <!-- Right Side Items -->
        <div class="navbar-nav ms-auto d-flex flex-row align-items-center gap-3">
            <!-- Notifications Dropdown -->
            <div class="dropdown">
                <button class="btn btn-outline-light text-dark position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        3
                        <span class="visually-hidden">unread notifications</span>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="min-width: 300px;">
                    <li class="px-3 py-2 border-bottom">
                        <h6 class="mb-0 fw-semibold">Notifications</h6>
                    </li>
                    <li><a class="dropdown-item py-2" href="#">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="fas fa-exclamation-triangle text-white fs-6"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-2">
                                <div class="fw-semibold small">Overdue Loans</div>
                                <div class="text-muted small">3 loans are overdue</div>
                            </div>
                        </div>
                    </a></li>
                    <li><a class="dropdown-item py-2" href="#">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-info rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="fas fa-user-plus text-white fs-6"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-2">
                                <div class="fw-semibold small">New Farmer Registration</div>
                                <div class="text-muted small">John Doe registered 2 hours ago</div>
                            </div>
                        </div>
                    </a></li>
                    <li><a class="dropdown-item py-2" href="#">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="fas fa-money-bill text-white fs-6"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-2">
                                <div class="fw-semibold small">Payment Received</div>
                                <div class="text-muted small">UGX 500,000 loan repayment</div>
                            </div>
                        </div>
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-center py-2 fw-semibold" href="#">View all notifications</a></li>
                </ul>
            </div>

            <!-- Quick Add Dropdown -->
            <div class="dropdown">
                <button class="btn btn-primary" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-plus me-1"></i>
                    Quick Add
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                    <li><a class="dropdown-item" href="{{ route('farmers.create') }}">
                        <i class="fas fa-user-plus me-2 text-success"></i>New Farmer
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('loans.create') }}">
                        <i class="fas fa-hand-holding-usd me-2 text-primary"></i>New Loan
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('purchases.create') }}">
                        <i class="fas fa-shopping-cart me-2 text-purple"></i>Record Purchase
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('sales.create') }}">
                        <i class="fas fa-cash-register me-2 text-warning"></i>Record Sale
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('employees.create') }}">
                        <i class="fas fa-user-tie me-2 text-info"></i>New Employee
                    </a></li>
                </ul>
            </div>

            <!-- User Profile Dropdown -->
            <div class="dropdown">
                <button class="btn btn-outline-light text-dark d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="bg-indigo-500 rounded-circle d-flex align-items-center justify-content-center text-white me-2" style="width: 32px; height: 32px;">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="d-none d-md-block text-start">
                        <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                        <div class="text-muted small">{{ auth()->user()->email }}</div>
                    </div>
                    <i class="fas fa-chevron-down ms-2 small"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="min-width: 200px;">
                    <li class="px-3 py-2 border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="bg-indigo-500 rounded-circle d-flex align-items-center justify-content-center text-white me-2" style="width: 40px; height: 40px;">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ auth()->user()->name }}</div>
                                <div class="text-muted small">{{ auth()->user()->email }}</div>
                            </div>
                        </div>
                    </li>
                    <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                        <i class="fas fa-user-edit me-2"></i>My Profile
                    </a></li>
                    <li><a class="dropdown-item py-2" href="{{ route('settings.index') }}">
                        <i class="fas fa-cog me-2"></i>Settings
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="mb-0">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i>Sign Out
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar Overlay -->
<div class="d-lg-none position-fixed top-0 start-0 w-100 h-100 bg-black bg-opacity-50" id="sidebarOverlay" style="z-index: 999; display: none;"></div>