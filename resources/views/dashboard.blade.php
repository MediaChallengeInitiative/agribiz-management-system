@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<style>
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
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.stats-icon {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.2);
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
    color: rgba(255,255,255,0.9);
    margin: 0;
    font-weight: 500;
    font-size: 0.9rem;
}

.stats-card small {
    color: rgba(255,255,255,0.7);
    font-size: 0.8rem;
}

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

.btn-outline-primary:hover,
.btn-outline-success:hover,
.btn-outline-info:hover,
.btn-outline-warning:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.rounded-circle {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.badge {
    font-weight: 500;
    padding: 0.5rem 1rem;
    border-radius: 0.75rem;
}

/* Chart container styling */
.chart-container {
    position: relative;
    height: 300px;
    background: #f8fafc;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Quick action buttons */
.quick-action-btn {
    border: 2px solid #e2e8f0;
    border-radius: 1rem;
    padding: 1.5rem;
    background: white;
    transition: all 0.3s ease;
    text-decoration: none;
    color: inherit;
    display: block;
}

.quick-action-btn:hover {
    border-color: var(--primary-color);
    background: rgba(79, 70, 229, 0.05);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    color: inherit;
    text-decoration: none;
}

/* Recent activity timeline */
.activity-timeline {
    position: relative;
}

.activity-timeline::before {
    content: '';
    position: absolute;
    left: 16px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e2e8f0;
}

.activity-item {
    position: relative;
    padding-left: 48px;
    padding-bottom: 1.5rem;
}

.activity-item::before {
    content: '';
    position: absolute;
    left: 8px;
    top: 4px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: white;
    border: 3px solid var(--primary-color);
}

/* Custom scrollbar for activities */
.activities-scroll {
    max-height: 400px;
    overflow-y: auto;
}

.activities-scroll::-webkit-scrollbar {
    width: 4px;
}

.activities-scroll::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 2px;
}

.activities-scroll::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 2px;
}

.activities-scroll::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Animation for cards */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card, .stats-card {
    animation: fadeInUp 0.6s ease-out forwards;
}

.card:nth-child(1) { animation-delay: 0.1s; }
.card:nth-child(2) { animation-delay: 0.2s; }
.card:nth-child(3) { animation-delay: 0.3s; }
.card:nth-child(4) { animation-delay: 0.4s; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Block Header -->
    <div class="block-header">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12">
                <h2>Dashboard</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i></a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ul>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="d-flex flex-row-reverse">
                    <div class="page_action">
                        <button type="button" class="btn btn-secondary" onclick="location.reload()">
                            <i class="fa fa-refresh"></i> Refresh Data
                        </button>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#quickActionsModal">
                            <i class="fa fa-bolt"></i> Quick Actions
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row clearfix row-deck">
        <!-- Farmers Stats -->
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="stats-card" style="--bg-color: #10b981; --bg-color-dark: #059669;">
                <div class="stats-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="flex-grow-1">
                    <h2>{{ \App\Models\Farmer::count() }}</h2>
                    <p class="mb-1">Total Farmers</p>
                    <small>{{ \App\Models\Farmer::whereMonth('created_at', date('m'))->count() }} added this month</small>
                </div>
            </div>
        </div>

        <!-- Loans Stats -->
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="stats-card" style="--bg-color: #3b82f6; --bg-color-dark: #2563eb;">
                <div class="stats-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div class="flex-grow-1">
                    <h2>{{ \App\Models\Loan::where('status', 'active')->count() }}</h2>
                    <p class="mb-1">Active Loans</p>
                    @php $overdueLoans = \App\Models\Loan::where('status', 'overdue')->count(); @endphp
                    <small>
                        @if($overdueLoans > 0)
                            {{ $overdueLoans }} overdue loans
                        @else
                            All loans current
                        @endif
                    </small>
                </div>
            </div>
        </div>

        <!-- Revenue Stats -->
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="stats-card" style="--bg-color: #8b5cf6; --bg-color-dark: #7c3aed;">
                <div class="stats-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="flex-grow-1">
                    <h2>{{ number_format(\App\Models\Sale::sum('total_amount') / 1000000, 1) }}M</h2>
                    <p class="mb-1">Total Revenue</p>
                    <small>UGX {{ number_format(\App\Models\Sale::sum('total_amount')) }}</small>
                </div>
            </div>
        </div>

        <!-- Inventory Stats -->
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="stats-card" style="--bg-color: #f59e0b; --bg-color-dark: #d97706;">
                <div class="stats-icon">
                    <i class="fas fa-warehouse"></i>
                </div>
                <div class="flex-grow-1">
                    <h2>{{ \App\Models\Inventory::count() }}</h2>
                    <p class="mb-1">Product Lines</p>
                    @php $lowStock = \App\Models\Inventory::where('quantity', '<', 10)->count(); @endphp
                    <small>
                        @if($lowStock > 0)
                            {{ $lowStock }} low stock items
                        @else
                            Stock levels good
                        @endif
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row clearfix">
        <!-- Recent Transactions Chart -->
        <div class="col-xl-8 col-lg-8 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Revenue Overview</h5>
                    <p class="text-muted small mb-0">Monthly sales and profit trends</p>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <div class="text-center">
                            <i class="fas fa-chart-area fs-1 text-muted mb-3"></i>
                            <p class="text-muted">Revenue Chart</p>
                            <small class="text-muted">Chart.js implementation</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-xl-4 col-lg-4 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                    <p class="text-muted small mb-0">Common tasks and shortcuts</p>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <a href="{{ route('farmers.create') }}" class="quick-action-btn text-center">
                                <div class="bg-success bg-opacity-15 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                                    <i class="fas fa-user-plus text-success fs-5"></i>
                                </div>
                                <div class="fw-semibold small">New Farmer</div>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('loans.create') }}" class="quick-action-btn text-center">
                                <div class="bg-primary bg-opacity-15 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                                    <i class="fas fa-hand-holding-usd text-primary fs-5"></i>
                                </div>
                                <div class="fw-semibold small">New Loan</div>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('purchases.create') }}" class="quick-action-btn text-center">
                                <div class="bg-info bg-opacity-15 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                                    <i class="fas fa-shopping-cart text-info fs-5"></i>
                                </div>
                                <div class="fw-semibold small">Record Purchase</div>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('sales.create') }}" class="quick-action-btn text-center">
                                <div class="bg-warning bg-opacity-15 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                                    <i class="fas fa-cash-register text-warning fs-5"></i>
                                </div>
                                <div class="fw-semibold small">Record Sale</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row clearfix">
        <!-- Recent Activities -->
        <div class="col-xl-6 col-lg-6 col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Recent Activities</h5>
                        <p class="text-muted small mb-0">Latest system updates</p>
                    </div>
                    <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="activities-scroll">
                        <div class="activity-timeline">
                            @forelse(\App\Models\ActivityLog::with('causer', 'subject')->latest()->limit(8)->get() as $activity)
                            <div class="activity-item">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fw-semibold">
                                            @if($activity->causer)
                                                {{ $activity->causer->name ?? 'System' }}
                                            @else
                                                System
                                            @endif
                                        </h6>
                                        <p class="small mb-1">
                                            {{ ucfirst($activity->description) }} 
                                            @if($activity->subject_type)
                                                {{ strtolower(class_basename($activity->subject_type)) }}
                                            @endif
                                        </p>
                                        <small class="text-muted">{{ $activity->created_at ? $activity->created_at->diffForHumans() : 'Unknown time' }}</small>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <span class="badge {{ 
                                            $activity->description === 'created' ? 'bg-success' :
                                            ($activity->description === 'updated' ? 'bg-primary' :
                                            ($activity->description === 'deleted' ? 'bg-danger' : 'bg-secondary'))
                                        }}">
                                            @if($activity->description === 'created')
                                                <i class="fas fa-plus"></i>
                                            @elseif($activity->description === 'updated')
                                                <i class="fas fa-edit"></i>
                                            @elseif($activity->description === 'deleted')
                                                <i class="fas fa-trash"></i>
                                            @else
                                                <i class="fas fa-activity"></i>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-4">
                                <i class="fas fa-history fs-1 text-muted mb-3"></i>
                                <p class="text-muted">No recent activities</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Loans -->
        <div class="col-xl-6 col-lg-6 col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Recent Loans</h5>
                        <p class="text-muted small mb-0">Latest loan applications</p>
                    </div>
                    <a href="{{ route('loans.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    @forelse(\App\Models\Loan::with('farmer')->latest()->limit(5)->get() as $loan)
                        <div class="d-flex align-items-center mb-3 {{ !$loop->last ? 'border-bottom pb-3' : '' }}">
                            <div class="bg-primary bg-opacity-15 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-hand-holding-usd text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-semibold">{{ $loan->farmer->name ?? 'Unknown Farmer' }}</h6>
                                <p class="small mb-1">UGX {{ number_format($loan->amount) }}</p>
                                <small class="text-muted">{{ $loan->created_at ? $loan->created_at->diffForHumans() : 'Unknown time' }}</small>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="badge {{ 
                                    $loan->status === 'active' ? 'bg-success' :
                                    ($loan->status === 'pending' ? 'bg-warning' :
                                    ($loan->status === 'overdue' ? 'bg-danger' : 'bg-secondary'))
                                }}">
                                    {{ ucfirst($loan->status) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="fas fa-hand-holding-usd fs-1 text-muted mb-3"></i>
                            <p class="text-muted">No loans found</p>
                            <a href="{{ route('loans.create') }}" class="btn btn-sm btn-primary">Create First Loan</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- System Status -->
    <div class="row clearfix">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">System Status</h5>
                    <p class="text-muted small mb-0">Current system health and metrics</p>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="text-center">
                                <div class="h4 text-success mb-2">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <h6 class="fw-semibold">Application</h6>
                                <small class="text-muted">Running Smoothly</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="text-center">
                                <div class="h4 text-success mb-2">
                                    <i class="fas fa-database"></i>
                                </div>
                                <h6 class="fw-semibold">Database</h6>
                                <small class="text-muted">Connected</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="text-center">
                                <div class="h4 text-info mb-2">
                                    <i class="fas fa-server"></i>
                                </div>
                                <h6 class="fw-semibold">Cache</h6>
                                <small class="text-muted">{{ config('cache.default') }}</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="text-center">
                                <div class="h4 text-info mb-2">
                                    <i class="fas fa-code-branch"></i>
                                </div>
                                <h6 class="fw-semibold">Version</h6>
                                <small class="text-muted">Laravel {{ app()->version() }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Auto-refresh dashboard every 5 minutes
setInterval(function() {
    fetch('{{ route("dashboard") }}', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        }
    })
    .then(response => {
        if (response.ok) {
            console.log('Dashboard data refreshed at:', new Date().toISOString());
        }
    })
    .catch(error => {
        console.error('Dashboard refresh failed:', error);
    });
}, 300000); // 5 minutes

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    // Initialize any charts here
    console.log('Dashboard initialized');

    // Add click handlers for quick actions
    document.querySelectorAll('.quick-action-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            // Optional: Add loading state
            const icon = this.querySelector('i');
            const originalClass = icon.className;
            icon.className = 'fas fa-spinner fa-spin';
            
            // Reset after navigation starts
            setTimeout(() => {
                icon.className = originalClass;
            }, 500);
        });
    });

    // Auto-update time stamps
    setInterval(function() {
        document.querySelectorAll('[data-timestamp]').forEach(element => {
            const timestamp = element.getAttribute('data-timestamp');
            if (timestamp) {
                element.textContent = moment(timestamp).fromNow();
            }
        });
    }, 60000); // Update every minute
});

// Handle refresh button
function refreshDashboard() {
    location.reload();
}

// Quick keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Alt + D for dashboard
    if (e.altKey && e.key === 'd') {
        e.preventDefault();
        window.location.href = '{{ route("dashboard") }}';
    }
    
    // Alt + F for new farmer
    if (e.altKey && e.key === 'f') {
        e.preventDefault();
        window.location.href = '{{ route("farmers.create") }}';
    }
    
    // Alt + L for new loan
    if (e.altKey && e.key === 'l') {
        e.preventDefault();
        window.location.href = '{{ route("loans.create") }}';
    }
});
</script>
@endpush
@endsection