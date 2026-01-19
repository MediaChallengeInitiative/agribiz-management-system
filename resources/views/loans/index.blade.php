@extends('layouts.admin')

@section('title', 'Loans Management')

@section('content')
<div class="container-fluid">
    <!-- Block Header -->
    <div class="block-header">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12">
                <h2>Loans Management</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i></a></li>
                    <li class="breadcrumb-item active">Loans</li>
                </ul>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="d-flex flex-row-reverse">
                    <div class="page_action">
                        <a href="{{ route('loans.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> New Loan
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
                    <i class="fas fa-file-invoice-dollar text-primary fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Loan::count() }}</h4>
                    <p class="text-muted">Total Loans</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-hand-holding-usd text-success fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Loan::where('status', 'active')->count() }}</h4>
                    <p class="text-muted">Active Loans</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-exclamation-triangle text-danger fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Loan::where('status', 'overdue')->count() }}</h4>
                    <p class="text-muted">Overdue Loans</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-coins text-warning fa-3x mb-3"></i>
                    <h4 class="m-b-0">UGX {{ number_format(\App\Models\Loan::sum('amount'), 0) }}</h4>
                    <p class="text-muted">Total Amount</p>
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
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" 
                                       id="search" 
                                       class="form-control" 
                                       placeholder="Search by loan number, farmer name...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select class="form-control" id="statusFilter">
                                    <option value="">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="active">Active</option>
                                    <option value="completed">Completed</option>
                                    <option value="overdue">Overdue</option>
                                    <option value="defaulted">Defaulted</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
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

    <!-- Loans Table -->
    <div class="row clearfix">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Loans</h3>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-vcenter data-table" id="loansTable">
                            <thead>
                                <tr>
                                    <th>Loan Details</th>
                                    <th>Farmer</th>
                                    <th>Amount</th>
                                    <th>Term</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($loans as $loan)
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-1 fw-semibold">{{ $loan->loan_number }}</h6>
                                            <small class="text-muted">Applied: {{ $loan->created_at ? $loan->created_at->format('M d, Y') : 'N/A' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 40px; height: 40px; font-weight: bold;">
                                                {{ substr($loan->farmer->name ?? 'U', 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-1 fw-semibold">{{ $loan->farmer->name ?? 'Unknown' }}</h6>
                                                <small class="text-muted">{{ $loan->farmer->phone ?? '' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">UGX {{ number_format($loan->amount, 0) }}</div>
                                            <small class="text-muted">@ {{ $loan->interest_rate }}% interest</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div>{{ $loan->duration }} {{ $loan->duration_unit }}</div>
                                            <small class="text-muted">Due: {{ $loan->due_date ? $loan->due_date->format('M d, Y') : 'N/A' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($loan->status === 'active')
                                            <span class="badge bg-primary">
                                                <i class="fa fa-dot-circle me-1"></i>Active
                                            </span>
                                        @elseif($loan->status === 'pending')
                                            <span class="badge bg-warning">
                                                <i class="fa fa-clock me-1"></i>Pending
                                            </span>
                                        @elseif($loan->status === 'completed')
                                            <span class="badge bg-success">
                                                <i class="fa fa-check-circle me-1"></i>Completed
                                            </span>
                                        @elseif($loan->status === 'overdue')
                                            <span class="badge bg-danger">
                                                <i class="fa fa-exclamation-triangle me-1"></i>Overdue
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($loan->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('loans.show', $loan) }}" 
                                               class="btn btn-sm btn-outline-primary" title="View">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            @if(in_array($loan->status, ['pending', 'active']))
                                            <a href="{{ route('loans.edit', $loan) }}" 
                                               class="btn btn-sm btn-outline-success" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            @endif
                                            @if($loan->status === 'active')
                                            <a href="{{ route('loans.repayments', $loan) }}" 
                                               class="btn btn-sm btn-outline-info" title="Repayments">
                                                <i class="fa fa-money-check-alt"></i>
                                            </a>
                                            @endif
                                            @if($loan->status === 'pending')
                                            <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-delete" 
                                                        data-item-name="{{ $loan->loan_number }}" title="Cancel">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div>
                                            <i class="fas fa-file-invoice-dollar fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No loans found</p>
                                            <a href="{{ route('loans.create') }}" class="btn btn-primary">
                                                Create your first loan
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if(isset($loans) && $loans->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $loans->links() }}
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
        initDataTable('#loansTable');
    }
    
    // Search functionality
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const table = document.getElementById('loansTable');
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        }, 300));
    }
    
    // Filter functionality
    const statusFilter = document.getElementById('statusFilter');
    const branchFilter = document.getElementById('branchFilter');
    
    function applyFilters() {
        const statusValue = statusFilter.value.toLowerCase();
        const branchValue = branchFilter.value;
        const table = document.getElementById('loansTable');
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const statusText = row.cells[4] ? row.cells[4].textContent.toLowerCase() : '';
            const branchText = row.cells[1] ? row.cells[1].textContent.toLowerCase() : '';
            
            const statusMatch = !statusValue || statusText.includes(statusValue);
            const branchMatch = !branchValue || branchText.includes(branchValue);
            
            row.style.display = statusMatch && branchMatch ? '' : 'none';
        });
    }
    
    if (statusFilter) {
        statusFilter.addEventListener('change', applyFilters);
    }
    
    if (branchFilter) {
        branchFilter.addEventListener('change', applyFilters);
    }
});
</script>
@endpush
@endsection