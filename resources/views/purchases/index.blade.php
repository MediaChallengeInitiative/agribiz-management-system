@extends('layouts.admin')

@section('title', 'Purchases Management')

@section('content')
<div class="container-fluid">
    <!-- Block Header -->
    <div class="block-header">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12">
                <h2>Purchases Management</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i></a></li>
                    <li class="breadcrumb-item active">Purchases</li>
                </ul>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="d-flex flex-row-reverse">
                    <div class="page_action">
                        <a href="{{ route('purchases.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> New Purchase
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row clearfix row-deck">
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-shopping-cart text-success fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Purchase::count() }}</h4>
                    <p class="text-muted">Total Purchases</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-month text-primary fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Purchase::whereMonth('created_at', date('m'))->count() }}</h4>
                    <p class="text-muted">This Month</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-coins text-info fa-3x mb-3"></i>
                    <h4 class="m-b-0">UGX {{ number_format(\App\Models\Purchase::sum('total_amount'), 0) }}</h4>
                    <p class="text-muted">Total Value</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-clock text-warning fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Purchase::where('status', 'pending')->count() }}</h4>
                    <p class="text-muted">Pending</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row clearfix">
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Purchase::where('status', 'completed')->count() }}</h4>
                    <p class="text-muted">Completed</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-times-circle text-danger fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Purchase::where('status', 'cancelled')->count() }}</h4>
                    <p class="text-muted">Cancelled</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-check text-info fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Purchase::whereDate('purchase_date', today())->count() }}</h4>
                    <p class="text-muted">Today's Purchases</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-chart-line text-primary fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Purchase::whereMonth('purchase_date', now()->month)->count() }}</h4>
                    <p class="text-muted">This Month</p>
                </div>
            </div>
        </div>
    </div>

        <!-- Filters -->
    <div class="row clearfix">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Filter Options</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group">
                                <input type="text" 
                                       id="search" 
                                       class="form-control" 
                                       placeholder="Search by purchase number, farmer, product...">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <select class="form-control" id="statusFilter">
                                    <option value="">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select class="form-control" id="productFilter">
                                    <option value="">All Products</option>
                                    <option value="maize">Maize</option>
                                    <option value="beans">Beans</option>
                                    <option value="coffee">Coffee</option>
                                    <option value="rice">Rice</option>
                                    <option value="groundnuts">Groundnuts</option>
                                    <option value="millet">Millet</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <select class="form-control" id="branchFilter">
                                    <option value="">All Branches</option>
                                    @foreach(\App\Models\Branch::all() as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Purchases Table -->
    <div class="row clearfix">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Purchases</h3>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-vcenter data-table" id="purchasesTable">
                            <thead>
                                <tr>
                                    <th>Purchase Details</th>
                                    <th>Farmer/Supplier</th>
                                    <th>Product</th>
                                    <th>Quantity & Price</th>
                                    <th>Details</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($purchases ?? [] as $purchase)
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-1 fw-semibold">{{ $purchase->purchase_number ?? 'PUR' . str_pad($loop->iteration, 4, '0', STR_PAD_LEFT) }}</h6>
                                            <small class="text-muted">{{ $purchase->created_at ? $purchase->created_at->format('M d, Y') : date('M d, Y') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 40px; height: 40px; font-weight: bold;">
                                                {{ substr(($purchase->farmer->first_name ?? 'S') . ' ' . ($purchase->farmer->last_name ?? ''), 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-1 fw-semibold">{{ ($purchase->farmer->first_name ?? '') . ' ' . ($purchase->farmer->last_name ?? '') ?: 'Unknown Farmer' }}</h6>
                                                <small class="text-muted">{{ $purchase->farmer ? 'Farmer' : 'Supplier' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ $purchase->produceType->name ?? 'Unknown Product' }}</div>
                                            <small class="text-muted">Grade: {{ $purchase->produceType->grade ?? 'Standard' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ number_format($purchase->quantity ?? 0, 2) }} {{ $purchase->produceType->unit ?? 'kg' }}</div>
                                            <small class="text-muted">@ UGX {{ number_format($purchase->unit_price ?? 0, 0) }}/{{ $purchase->produceType->unit ?? 'kg' }}</small>
                                            <div class="text-success fw-bold">Total: UGX {{ number_format($purchase->total_amount ?? 0, 0) }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            @php
                                                $statusClass = match($purchase->status ?? 'completed') {
                                                    'pending' => 'bg-warning',
                                                    'completed' => 'bg-success',
                                                    'cancelled' => 'bg-danger',
                                                    default => 'bg-secondary'
                                                };
                                                $statusIcon = match($purchase->status ?? 'completed') {
                                                    'pending' => 'fa-clock',
                                                    'completed' => 'fa-check-circle',
                                                    'cancelled' => 'fa-times-circle',
                                                    default => 'fa-question-circle'
                                                };
                                            @endphp
                                            <span class="badge {{ $statusClass }}">
                                                <i class="fa {{ $statusIcon }} me-1"></i>{{ ucfirst($purchase->status ?? 'completed') }}
                                            </span>
                                            @if($purchase->linked_to_loan ?? false)
                                                <br><small class="text-info mt-1"><i class="fa fa-link me-1"></i>Linked to Loan</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('purchases.show', $purchase->id ?? 1) }}" 
                                               class="btn btn-sm btn-outline-primary" title="View">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a href="{{ route('purchases.edit', $purchase->id ?? 1) }}" 
                                               class="btn btn-sm btn-outline-success" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('purchases.destroy', $purchase->id ?? 1) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-delete" 
                                                        data-item-name="{{ $purchase->purchase_number }}" title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div>
                                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No purchases found</p>
                                            <a href="{{ route('purchases.create') }}" class="btn btn-primary">
                                                Create your first purchase
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if(isset($purchases) && $purchases->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $purchases->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize DataTable
    if ($.fn.DataTable) {
        initDataTable('#purchasesTable');
    }
    
    // Search functionality
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const table = document.getElementById('purchasesTable');
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        }, 300));
    }
    
    // Filter functionality
    const statusFilter = document.getElementById('statusFilter');
    const productFilter = document.getElementById('productFilter');
    const branchFilter = document.getElementById('branchFilter');
    
    function applyFilters() {
        const statusValue = statusFilter.value.toLowerCase();
        const productValue = productFilter.value.toLowerCase();
        const branchValue = branchFilter.value;
        const table = document.getElementById('purchasesTable');
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const statusText = row.cells[4] ? row.cells[4].textContent.toLowerCase() : '';
            const productText = row.cells[2] ? row.cells[2].textContent.toLowerCase() : '';
            const supplierText = row.cells[1] ? row.cells[1].textContent.toLowerCase() : '';
            
            const statusMatch = !statusValue || statusText.includes(statusValue);
            const productMatch = !productValue || productText.includes(productValue);
            const branchMatch = !branchValue || supplierText.includes(branchValue);
            
            row.style.display = statusMatch && productMatch && branchMatch ? '' : 'none';
        });
    }
    
    if (statusFilter) {
        statusFilter.addEventListener('change', applyFilters);
    }
    
    if (productFilter) {
        productFilter.addEventListener('change', applyFilters);
    }
    
    if (branchFilter) {
        branchFilter.addEventListener('change', applyFilters);
    }
});
</script>
@endpush
@endsection