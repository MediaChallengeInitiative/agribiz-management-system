@extends('layouts.admin')

@section('title', 'Reports & Analytics')

@section('content')
<div class="container-fluid">
    <!-- Block Header -->
    <div class="block-header">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12">
                <h2>Reports & Analytics</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i></a></li>
                    <li class="breadcrumb-item active">Reports</li>
                </ul>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="d-flex flex-row-reverse">
                    <div class="page_action">
                        <button type="button" class="btn btn-primary" onclick="exportData()">
                            <i class="fa fa-download"></i> Export Data
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Categories -->
    <div class="row clearfix">
        <!-- Financial Reports -->
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>Financial Reports
                    </h3>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">Revenue, profit & loss analysis</p>
                    <div class="list-group list-group-flush">
                        <a href="{{ route('reports.financial') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            Monthly P&L Statement
                            <i class="fas fa-arrow-right text-success"></i>
                        </a>
                        <a href="{{ route('reports.revenue') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            Revenue Analysis
                            <i class="fas fa-arrow-right text-success"></i>
                        </a>
                        <a href="{{ route('reports.cash-flow') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            Cash Flow Report
                            <i class="fas fa-arrow-right text-success"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Operational Reports -->
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-cogs me-2"></i>Operational Reports
                    </h3>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">Business operations & productivity</p>
                    <div class="list-group list-group-flush">
                        <a href="{{ route('reports.operational') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            Purchase Summary
                            <i class="fas fa-arrow-right text-primary"></i>
                        </a>
                        <a href="{{ route('reports.sales') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            Sales Performance
                            <i class="fas fa-arrow-right text-primary"></i>
                        </a>
                        <a href="{{ route('reports.inventory') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            Inventory Turnover
                            <i class="fas fa-arrow-right text-primary"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Farmer & Loan Reports -->
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>Farmer & Loan Reports
                    </h3>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">Customer insights & loan performance</p>
                    <div class="list-group list-group-flush">
                        <a href="{{ route('reports.loans') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            Loan Portfolio
                            <i class="fas fa-arrow-right text-info"></i>
                        </a>
                        <a href="{{ route('reports.farmers') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            Farmer Analytics
                            <i class="fas fa-arrow-right text-info"></i>
                        </a>
                        <a href="{{ route('reports.repayments') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            Repayment Trends
                            <i class="fas fa-arrow-right text-info"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Performance Indicators -->
    <div class="row clearfix">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Key Performance Indicators</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="info-box bg-success text-white">
                                <span class="info-box-icon"><i class="fas fa-chart-line"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Revenue</span>
                                    <span class="info-box-number">UGX {{ number_format(\App\Models\Sale::sum('total_amount'), 0) }}</span>
                                    <span class="progress-description">This month</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="info-box bg-primary text-white">
                                <span class="info-box-icon"><i class="fas fa-hand-holding-usd"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Active Loans</span>
                                    <span class="info-box-number">{{ \App\Models\Loan::where('status', 'active')->count() }}</span>
                                    <span class="progress-description">Currently outstanding</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="info-box bg-info text-white">
                                <span class="info-box-icon"><i class="fas fa-shopping-cart"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Purchases</span>
                                    <span class="info-box-number">{{ \App\Models\Purchase::whereMonth('created_at', date('m'))->count() }}</span>
                                    <span class="progress-description">This month</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="info-box bg-warning text-white">
                                <span class="info-box-icon"><i class="fas fa-users"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Active Farmers</span>
                                    <span class="info-box-number">{{ \App\Models\Farmer::where('status', 'active')->count() }}</span>
                                    <span class="progress-description">Registered farmers</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Alerts -->
    <div class="row clearfix">
        <!-- Recent Activity -->
        <div class="col-lg-6 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Activity</h3>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled activity-list">
                        <li>
                            <div class="activity-user">
                                <i class="fas fa-money-check-alt bg-success text-white rounded-circle p-2"></i>
                            </div>
                            <div class="activity-content">
                                <h6 class="mb-1">Loan payment received</h6>
                                <small class="text-muted">UGX 500,000 from John Doe • 2 hours ago</small>
                            </div>
                        </li>
                        <li>
                            <div class="activity-user">
                                <i class="fas fa-shopping-cart bg-primary text-white rounded-circle p-2"></i>
                            </div>
                            <div class="activity-content">
                                <h6 class="mb-1">New purchase recorded</h6>
                                <small class="text-muted">500kg maize from Mary Jane • 4 hours ago</small>
                            </div>
                        </li>
                        <li>
                            <div class="activity-user">
                                <i class="fas fa-user-plus bg-info text-white rounded-circle p-2"></i>
                            </div>
                            <div class="activity-content">
                                <h6 class="mb-1">New farmer registered</h6>
                                <small class="text-muted">Peter Mukasa joined the system • 6 hours ago</small>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Alerts & Notifications -->
        <div class="col-lg-6 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Alerts & Notifications</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                        <div>
                            <h6 class="mb-1 fw-semibold">3 overdue loans</h6>
                            <small>Require immediate attention</small>
                        </div>
                    </div>

                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="fas fa-boxes me-3 fs-4"></i>
                        <div>
                            <h6 class="mb-1 fw-semibold">Low inventory warning</h6>
                            <small>5 items below minimum stock</small>
                        </div>
                    </div>

                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="fas fa-calendar me-3 fs-4"></i>
                        <div>
                            <h6 class="mb-1 fw-semibold">Monthly report due</h6>
                            <small>Generate end-of-month reports</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Report Actions -->
    <div class="row clearfix">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Quick Report Actions</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                            <button onclick="generateReport('monthly')" class="btn btn-success w-100 h-100 py-4">
                                <i class="fas fa-calendar-alt me-2"></i>Monthly Report
                            </button>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                            <button onclick="generateReport('quarterly')" class="btn btn-primary w-100 h-100 py-4">
                                <i class="fas fa-chart-bar me-2"></i>Quarterly Report
                            </button>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                            <button onclick="generateReport('annual')" class="btn btn-info w-100 h-100 py-4">
                                <i class="fas fa-chart-pie me-2"></i>Annual Report
                            </button>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                            <button onclick="exportData()" class="btn btn-warning w-100 h-100 py-4">
                                <i class="fas fa-download me-2"></i>Export Data
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.info-box {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
    border-radius: 10px;
    padding: 20px;
    min-height: 110px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.info-box-icon {
    font-size: 3rem;
    margin-right: 20px;
    opacity: 0.8;
}

.info-box-number {
    font-size: 1.5rem;
    font-weight: 600;
    display: block;
    margin: 5px 0;
}

.activity-list {
    padding: 0;
}

.activity-list li {
    display: flex;
    align-items: start;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.activity-list li:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.activity-user {
    margin-right: 15px;
    flex-shrink: 0;
}

.activity-content h6 {
    color: #333;
    font-size: 0.95rem;
}
</style>
@endpush

@push('scripts')
<script>
function generateReport(type) {
    showLoadingModal();
    // Simulate report generation
    setTimeout(function() {
        hideLoadingModal();
        showToast(`Generating ${type} report...`, 'info');
        // In a real application, this would trigger report generation
    }, 1000);
}

function exportData() {
    showLoadingModal();
    // Simulate data export
    setTimeout(function() {
        hideLoadingModal();
        showToast('Preparing data export...', 'info');
        // In a real application, this would trigger data export
    }, 1000);
}

// Chart initialization
document.addEventListener('DOMContentLoaded', function() {
    // You can initialize charts here if needed
});
</script>
@endpush
@endsection