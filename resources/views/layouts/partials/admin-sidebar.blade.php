<div class="sidebar" id="sidebar">
    <!-- Brand -->
    <div class="sidebar-brand">
        <div class="d-flex align-items-center">
            <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 d-flex align-items-center justify-content-center shadow-lg me-3" style="width: 40px; height: 40px;">
                <i class="fas fa-seedling text-white"></i>
            </div>
            <div>
                <h5 class="text-white mb-0 fw-bold">AgriBusiness</h5>
                <small class="text-light opacity-75">Management System</small>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <div class="sidebar-menu">
        <!-- Dashboard -->
        <div class="menu-item">
            <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="menu-icon fas fa-chart-pie"></i>
                <span>Dashboard</span>
                @if(request()->routeIs('dashboard'))
                    <div class="ms-auto">
                        <div class="bg-white rounded-circle" style="width: 8px; height: 8px; animation: pulse 2s infinite;"></div>
                    </div>
                @endif
            </a>
        </div>

        <!-- Farmers Management -->
        <div class="menu-item">
            <a href="{{ route('farmers.index') }}" class="menu-link {{ request()->routeIs('farmers.*') ? 'active' : '' }}">
                <i class="menu-icon fas fa-users"></i>
                <span>Farmers</span>
                <div class="ms-auto">
                    <span class="badge bg-success bg-opacity-25 text-success border-0">{{ \App\Models\Farmer::count() }}</span>
                </div>
            </a>
        </div>

        <!-- Loans Management -->
        <div class="menu-item">
            <a href="{{ route('loans.index') }}" class="menu-link {{ request()->routeIs('loans.*') ? 'active' : '' }}">
                <i class="menu-icon fas fa-hand-holding-usd"></i>
                <span>Loans</span>
                @php $overdueCount = \App\Models\Loan::where('status', 'overdue')->count(); @endphp
                @if($overdueCount > 0)
                    <div class="ms-auto">
                        <span class="badge bg-danger bg-opacity-25 text-danger border-0 animate__animated animate__pulse animate__infinite">{{ $overdueCount }}</span>
                    </div>
                @endif
            </a>
        </div>

        <!-- Transactions Section -->
        <div class="menu-section">
            <div class="menu-section-title text-light opacity-50 text-uppercase fw-semibold small px-3 py-2">
                <i class="fas fa-exchange-alt me-2"></i>Transactions
            </div>
        </div>

        <!-- Purchases -->
        <div class="menu-item">
            <a href="{{ route('purchases.index') }}" class="menu-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                <i class="menu-icon fas fa-shopping-cart"></i>
                <span>Purchases</span>
                <div class="ms-auto">
                    <span class="badge bg-purple bg-opacity-25 text-purple border-0">{{ \App\Models\Purchase::count() }}</span>
                </div>
            </a>
        </div>

        <!-- Sales -->
        <div class="menu-item">
            <a href="{{ route('sales.index') }}" class="menu-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                <i class="menu-icon fas fa-cash-register"></i>
                <span>Sales</span>
                <div class="ms-auto">
                    <span class="badge bg-warning bg-opacity-25 text-warning border-0">{{ \App\Models\Sale::count() }}</span>
                </div>
            </a>
        </div>

        <!-- Inventory -->
        <div class="menu-item">
            <a href="{{ route('inventory.index') }}" class="menu-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                <i class="menu-icon fas fa-warehouse"></i>
                <span>Inventory</span>
                @php $lowStockCount = \App\Models\Inventory::where('quantity', '<', 10)->count(); @endphp
                @if($lowStockCount > 0)
                    <div class="ms-auto">
                        <span class="badge bg-warning bg-opacity-25 text-warning border-0" title="Low stock items">{{ $lowStockCount }}</span>
                    </div>
                @endif
            </a>
        </div>

        <!-- HR Section -->
        <div class="menu-section">
            <div class="menu-section-title text-light opacity-50 text-uppercase fw-semibold small px-3 py-2">
                <i class="fas fa-users-cog me-2"></i>Human Resources
            </div>
        </div>

        <!-- Employees -->
        <div class="menu-item">
            <a href="{{ route('employees.index') }}" class="menu-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                <i class="menu-icon fas fa-user-tie"></i>
                <span>Employees</span>
                <div class="ms-auto">
                    <span class="badge bg-info bg-opacity-25 text-info border-0">{{ \App\Models\Employee::count() }}</span>
                </div>
            </a>
        </div>

        <!-- Salary Payments -->
        <div class="menu-item">
            <a href="{{ route('salary-payments.index') }}" class="menu-link {{ request()->routeIs('salary-payments.*') ? 'active' : '' }}">
                <i class="menu-icon fas fa-money-check-alt"></i>
                <span>Salary Payments</span>
            </a>
        </div>

        <!-- Reports Section -->
        <div class="menu-section">
            <div class="menu-section-title text-light opacity-50 text-uppercase fw-semibold small px-3 py-2">
                <i class="fas fa-chart-line me-2"></i>Analytics
            </div>
        </div>

        <!-- Reports -->
        <div class="menu-item">
            <a href="{{ route('reports.index') }}" class="menu-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="menu-icon fas fa-chart-bar"></i>
                <span>Reports</span>
            </a>
        </div>

        <!-- System Section -->
        <div class="menu-section">
            <div class="menu-section-title text-light opacity-50 text-uppercase fw-semibold small px-3 py-2">
                <i class="fas fa-cogs me-2"></i>System
            </div>
        </div>

        <!-- User Management -->
        <div class="menu-item">
            <a href="{{ route('users.index') }}" class="menu-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="menu-icon fas fa-users-cog"></i>
                <span>Users</span>
                <div class="ms-auto">
                    <span class="badge bg-secondary bg-opacity-25 text-secondary border-0">{{ \App\Models\User::count() }}</span>
                </div>
            </a>
        </div>

        <!-- Branch Management -->
        <div class="menu-item">
            <a href="{{ route('branches.index') }}" class="menu-link {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                <i class="menu-icon fas fa-building"></i>
                <span>Branches</span>
                <div class="ms-auto">
                    <span class="badge bg-primary bg-opacity-25 text-primary border-0">{{ \App\Models\Branch::count() }}</span>
                </div>
            </a>
        </div>

        <!-- Settings -->
        <div class="menu-item">
            <a href="{{ route('settings.index') }}" class="menu-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="menu-icon fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </div>

        <!-- Help & Support -->
        <div class="menu-section">
            <div class="menu-section-title text-light opacity-50 text-uppercase fw-semibold small px-3 py-2">
                <i class="fas fa-life-ring me-2"></i>Support
            </div>
        </div>

        <!-- Documentation -->
        <div class="menu-item">
            <a href="#" class="menu-link" onclick="openDocumentation()">
                <i class="menu-icon fas fa-book"></i>
                <span>Documentation</span>
                <div class="ms-auto">
                    <i class="fas fa-external-link-alt text-light opacity-50 small"></i>
                </div>
            </a>
        </div>

        <!-- Help Center -->
        <div class="menu-item">
            <a href="#" class="menu-link" onclick="openHelpCenter()">
                <i class="menu-icon fas fa-question-circle"></i>
                <span>Help Center</span>
                <div class="ms-auto">
                    <i class="fas fa-external-link-alt text-light opacity-50 small"></i>
                </div>
            </a>
        </div>
    </div>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer p-3 border-top border-light border-opacity-10 mt-auto">
        <div class="d-flex align-items-center justify-content-between text-light">
            <div>
                <small class="opacity-75">Version</small>
                <div class="fw-semibold small">v1.0.0</div>
            </div>
            <div class="text-end">
                <small class="opacity-75">Laravel</small>
                <div class="fw-semibold small">{{ app()->version() }}</div>
            </div>
        </div>
    </div>
</div>

<style>
.menu-section {
    margin: 1rem 0 0.5rem 0;
}

.menu-section-title {
    letter-spacing: 0.05em;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

/* Badge colors */
.text-purple { color: #8b5cf6 !important; }
.bg-purple { background-color: #8b5cf6 !important; }

/* Sidebar responsive */
@media (max-width: 991.98px) {
    .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .sidebar.show {
        transform: translateX(0);
    }
}

/* Menu link hover effects */
.menu-link {
    position: relative;
    overflow: hidden;
}

.menu-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
    transition: left 0.5s;
}

.menu-link:hover::before {
    left: 100%;
}

/* Active menu item glow effect */
.menu-link.active {
    box-shadow: 0 0 20px rgba(79, 70, 229, 0.3);
}

/* Smooth scrolling for sidebar */
.sidebar {
    scroll-behavior: smooth;
}

/* Custom badge animations */
.badge {
    transition: all 0.3s ease;
}

.menu-link:hover .badge {
    transform: scale(1.1);
}

/* Sidebar footer positioning */
.sidebar {
    display: flex;
    flex-direction: column;
}

.sidebar-menu {
    flex-grow: 1;
    overflow-y: auto;
    padding-bottom: 1rem;
}

.sidebar-footer {
    margin-top: auto;
    flex-shrink: 0;
}
</style>

<script>
// Sidebar toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            overlay.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
        });
    }
    
    if (overlay) {
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            overlay.style.display = 'none';
        });
    }
    
    // Close sidebar on window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
            sidebar.classList.remove('show');
            overlay.style.display = 'none';
        }
    });
});

function openDocumentation() {
    window.open('#', '_blank');
}

function openHelpCenter() {
    window.open('#', '_blank');
}
</script>