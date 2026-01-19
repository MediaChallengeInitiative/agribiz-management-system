@extends('layouts.admin')

@section('title', 'Employee Management')

@section('content')
<div class="container-fluid">
    <!-- Block Header -->
    <div class="block-header">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12">
                <h2>Employee Management</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i></a></li>
                    <li class="breadcrumb-item active">Employees</li>
                </ul>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="d-flex flex-row-reverse">
                    <div class="page_action">
                        <a href="{{ route('employees.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Add Employee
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
                    <i class="fas fa-users text-primary fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Employee::count() }}</h4>
                    <p class="text-muted">Total Employees</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-user-check text-success fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Employee::where('status', 'active')->count() }}</h4>
                    <p class="text-muted">Active</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-building text-info fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Employee::distinct('department')->count('department') }}</h4>
                    <p class="text-muted">Departments</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-money-bill-wave text-warning fa-3x mb-3"></i>
                    <h4 class="m-b-0">UGX {{ number_format(\App\Models\Employee::sum('base_salary'), 0) }}</h4>
                    <p class="text-muted">Total Salaries</p>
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
                                       placeholder="Search by name, email, or employee ID...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <select class="form-control" id="departmentFilter">
                                    <option value="">All Departments</option>
                                    <option value="administration">Administration</option>
                                    <option value="field_operations">Field Operations</option>
                                    <option value="finance">Finance</option>
                                    <option value="marketing">Marketing</option>
                                    <option value="warehouse">Warehouse</option>
                                    <option value="it">IT Support</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select class="form-control" id="statusFilter">
                                    <option value="">All Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="suspended">Suspended</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Employees Table -->
    <div class="row clearfix">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Employees</h3>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-vcenter data-table" id="employeesTable">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Contact</th>
                                    <th>Position</th>
                                    <th>Department</th>
                                    <th>Salary</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employees ?? \App\Models\Employee::all() as $employee)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($employee->photo ?? null)
                                                <img src="{{ $employee->photo }}" class="rounded-circle me-3" 
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                     style="width: 40px; height: 40px; font-weight: bold;">
                                                    {{ substr(($employee->first_name ?? 'John') . ' ' . ($employee->last_name ?? 'Doe'), 0, 1) }}
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-1 fw-semibold">{{ ($employee->first_name ?? 'John') . ' ' . ($employee->last_name ?? 'Doe') }}</h6>
                                                <small class="text-muted">ID: {{ $employee->employee_number ?? 'EMP001' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $employee->phone ?? '+256 700 000000' }}</div>
                                        <small class="text-muted">{{ $employee->email ?? 'john.doe@example.com' }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $employee->position ?? 'Field Officer' }}</div>
                                        <small class="text-muted">Joined: {{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('M Y') : ($employee->created_at ? $employee->created_at->format('M Y') : 'Jan 2024') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ ucwords(str_replace('_', ' ', $employee->department ?? 'field_operations')) }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">UGX {{ number_format($employee->base_salary ?? 800000, 0) }}</div>
                                        <small class="text-muted">per month</small>
                                    </td>
                                    <td>
                                        @if(($employee->status ?? 'active') === 'active')
                                            <span class="badge bg-success">
                                                <i class="fa fa-dot-circle me-1"></i>Active
                                            </span>
                                        @elseif(($employee->status ?? 'active') === 'inactive')
                                            <span class="badge bg-secondary">
                                                <i class="fa fa-dot-circle me-1"></i>Inactive
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="fa fa-dot-circle me-1"></i>{{ ucfirst($employee->status ?? 'active') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('employees.show', $employee->id ?? 1) }}" 
                                               class="btn btn-sm btn-outline-primary" title="View">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a href="{{ route('employees.edit', $employee->id ?? 1) }}" 
                                               class="btn btn-sm btn-outline-success" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="{{ route('salary-payments.create', ['employee' => $employee->id ?? 1]) }}" 
                                               class="btn btn-sm btn-outline-info" title="Pay Salary">
                                                <i class="fa fa-money-check-alt"></i>
                                            </a>
                                            <form action="{{ route('employees.destroy', $employee->id ?? 1) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-delete" 
                                                        data-item-name="{{ ($employee->first_name ?? 'John') . ' ' . ($employee->last_name ?? 'Doe') }}" title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div>
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No employees found</p>
                                            <a href="{{ route('employees.create') }}" class="btn btn-primary">
                                                Add your first employee
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if(isset($employees) && $employees->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $employees->links() }}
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
        initDataTable('#employeesTable');
    }
    
    // Search functionality
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const table = document.getElementById('employeesTable');
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        }, 300));
    }
    
    // Filter functionality
    const departmentFilter = document.getElementById('departmentFilter');
    const statusFilter = document.getElementById('statusFilter');
    
    function applyFilters() {
        const departmentValue = departmentFilter.value.toLowerCase();
        const statusValue = statusFilter.value.toLowerCase();
        const table = document.getElementById('employeesTable');
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const departmentText = row.cells[3] ? row.cells[3].textContent.toLowerCase() : '';
            const statusText = row.cells[5] ? row.cells[5].textContent.toLowerCase() : '';
            
            const departmentMatch = !departmentValue || departmentText.includes(departmentValue.replace('_', ' '));
            const statusMatch = !statusValue || statusText.includes(statusValue);
            
            row.style.display = departmentMatch && statusMatch ? '' : 'none';
        });
    }
    
    if (departmentFilter) {
        departmentFilter.addEventListener('change', applyFilters);
    }
    
    if (statusFilter) {
        statusFilter.addEventListener('change', applyFilters);
    }
});
</script>
@endpush
@endsection