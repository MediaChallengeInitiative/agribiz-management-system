@extends('layouts.admin')

@section('title', 'Sales Management')

@section('content')
<div class="container-fluid">
    <!-- Block Header -->
    <div class="block-header">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12">
                <h2>Sales Management</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i></a></li>
                    <li class="breadcrumb-item active">Sales</li>
                </ul>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="d-flex flex-row-reverse">
                    <div class="page_action">
                        <a href="{{ route('sales.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> New Sale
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
                    <i class="fas fa-chart-line text-success fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Sale::count() }}</h4>
                    <p class="text-muted">Total Sales</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-money-bill-wave text-primary fa-3x mb-3"></i>
                    <h4 class="m-b-0">UGX {{ number_format(\App\Models\Sale::sum('total_amount'), 0) }}</h4>
                    <p class="text-muted">Total Revenue</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-month text-info fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Sale::whereMonth('created_at', date('m'))->count() }}</h4>
                    <p class="text-muted">This Month</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-clock text-warning fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Sale::where('status', 'pending')->count() }}</h4>
                    <p class="text-muted">Pending Sales</p>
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <input type="text" 
                                       id="search" 
                                       class="form-control" 
                                       placeholder="Search by sale number, customer, product...">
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
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <input type="date" 
                                       class="form-control" 
                                       id="dateFilter"
                                       placeholder="Filter by date">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Table -->
    <div class="row clearfix">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Sales</h3>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-vcenter data-table" id="salesTable">
                            <thead>
                                <tr>
                                    <th>Sale Details</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Quantity & Price</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sales ?? [] as $sale)
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-1 fw-semibold">{{ $sale->sale_number ?? 'SAL' . str_pad($loop->iteration, 4, '0', STR_PAD_LEFT) }}</h6>
                                            <small class="text-muted">{{ $sale->created_at ? $sale->created_at->format('M d, Y') : date('M d, Y') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 40px; height: 40px; font-weight: bold;">
                                                {{ substr($sale->customer_name ?? 'Customer Name', 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-1 fw-semibold">{{ $sale->customer_name ?? 'Customer Name' }}</h6>
                                                <small class="text-muted">{{ $sale->customer_phone ?? '+256 700 000000' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ ucfirst($sale->product_name ?? 'Maize') }}</div>
                                            <small class="text-muted">Grade: {{ $sale->grade ?? 'Standard' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ $sale->quantity ?? '100' }} {{ $sale->unit ?? 'kg' }}</div>
                                            <small class="text-muted">@ UGX {{ number_format($sale->unit_price ?? 3000, 0) }}/{{ $sale->unit ?? 'kg' }}</small>
                                            <div class="text-success fw-bold">Total: UGX {{ number_format($sale->total_amount ?? 300000, 0) }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        @if(($sale->status ?? 'completed') === 'completed')
                                            <span class="badge bg-success">
                                                <i class="fa fa-check-circle me-1"></i>Completed
                                            </span>
                                        @elseif(($sale->status ?? 'completed') === 'pending')
                                            <span class="badge bg-warning">
                                                <i class="fa fa-clock me-1"></i>Pending
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($sale->status ?? 'completed') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('sales.show', $sale->id ?? 1) }}" 
                                               class="btn btn-sm btn-outline-primary" title="View">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a href="{{ route('sales.edit', $sale->id ?? 1) }}" 
                                               class="btn btn-sm btn-outline-success" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="{{ route('sales.invoice', $sale->id ?? 1) }}" 
                                               class="btn btn-sm btn-outline-info" title="Invoice">
                                                <i class="fa fa-file-invoice"></i>
                                            </a>
                                            <form action="{{ route('sales.destroy', $sale->id ?? 1) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-delete" 
                                                        data-item-name="{{ $sale->sale_number }}" title="Delete">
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
                                            <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No sales found</p>
                                            <a href="{{ route('sales.create') }}" class="btn btn-primary">
                                                Create your first sale
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if(isset($sales) && $sales->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $sales->links() }}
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
        initDataTable('#salesTable');
    }
    
    // Search functionality
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const table = document.getElementById('salesTable');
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
    const dateFilter = document.getElementById('dateFilter');
    
    function applyFilters() {
        const statusValue = statusFilter.value.toLowerCase();
        const productValue = productFilter.value.toLowerCase();
        const dateValue = dateFilter.value;
        const table = document.getElementById('salesTable');
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const statusText = row.cells[4] ? row.cells[4].textContent.toLowerCase() : '';
            const productText = row.cells[2] ? row.cells[2].textContent.toLowerCase() : '';
            const dateText = row.cells[0] ? row.cells[0].textContent.toLowerCase() : '';
            
            const statusMatch = !statusValue || statusText.includes(statusValue);
            const productMatch = !productValue || productText.includes(productValue);
            const dateMatch = !dateValue || dateText.includes(dateValue);
            
            row.style.display = statusMatch && productMatch && dateMatch ? '' : 'none';
        });
    }
    
    if (statusFilter) {
        statusFilter.addEventListener('change', applyFilters);
    }
    
    if (productFilter) {
        productFilter.addEventListener('change', applyFilters);
    }
    
    if (dateFilter) {
        dateFilter.addEventListener('change', applyFilters);
    }
});
</script>
@endpush
@endsection