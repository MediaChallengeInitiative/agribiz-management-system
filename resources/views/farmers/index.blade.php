@extends('layouts.admin')

@section('title', 'Farmers Management')

@section('content')
<div class="container-fluid">
    <!-- Block Header -->
    <div class="block-header">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12">
                <h2>Farmers Management</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i></a></li>
                    <li class="breadcrumb-item active">Farmers</li>
                </ul>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="d-flex flex-row-reverse">
                    <div class="page_action">
                        <a href="{{ route('farmers.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Add New Farmer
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
                    <i class="fas fa-users text-success fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Farmer::count() }}</h4>
                    <p class="text-muted">Total Farmers</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-hand-holding-usd text-primary fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Loan::where('status', 'active')->count() }}</h4>
                    <p class="text-muted">Active Loans</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-shopping-cart text-info fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Purchase::count() }}</h4>
                    <p class="text-muted">Total Purchases</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-chart-line text-warning fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Farmer::whereMonth('created_at', date('m'))->count() }}</h4>
                    <p class="text-muted">This Month</p>
                </div>
            </div>
        </div>
    </div>

        <!-- Farmers Table -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Farmers</h3>
                    <div class="card-options">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search farmers..." id="farmersSearch">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fa fa-search"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-vcenter data-table" id="farmersTable">
                            <thead>
                                <tr>
                                    <th>Farmer Details</th>
                                    <th>Contact</th>
                                    <th>Branch</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($farmers as $farmer)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 40px; height: 40px; font-weight: bold;">
                                                {{ substr($farmer->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-1 fw-semibold">{{ $farmer->name }}</h6>
                                                <small class="text-muted">ID: {{ $farmer->farmer_id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $farmer->phone }}</div>
                                        <small class="text-muted">{{ $farmer->email }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $farmer->branch->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        @if($farmer->status === 'active')
                                            <span class="badge bg-success">
                                                <i class="fa fa-dot-circle me-1"></i>Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fa fa-dot-circle me-1"></i>Inactive
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $farmer->created_at ? $farmer->created_at->format('M d, Y') : 'N/A' }}</td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('farmers.show', $farmer) }}" 
                                               class="btn btn-sm btn-outline-primary" title="View">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a href="{{ route('farmers.edit', $farmer) }}" 
                                               class="btn btn-sm btn-outline-success" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('farmers.destroy', $farmer) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-delete" 
                                                        data-item-name="{{ $farmer->name }}" title="Delete">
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
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No farmers found</p>
                                            <a href="{{ route('farmers.create') }}" class="btn btn-primary">
                                                Add your first farmer
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($farmers->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $farmers->links() }}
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
        initDataTable('#farmersTable');
    }
    
    // Search functionality
    const searchInput = document.getElementById('farmersSearch');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const table = document.getElementById('farmersTable');
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        }, 300));
    }
});
</script>
@endpush
@endsection