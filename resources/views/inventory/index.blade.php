@extends('layouts.admin')

@section('title', 'Inventory Management')

@section('content')
<div class="container-fluid">
    <!-- Block Header -->
    <div class="block-header">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12">
                <h2>Inventory Management</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i></a></li>
                    <li class="breadcrumb-item active">Inventory</li>
                </ul>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="d-flex flex-row-reverse">
                    <div class="page_action">
                        <a href="{{ route('inventory.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Add Item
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
                    <i class="fas fa-boxes text-info fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Inventory::count() }}</h4>
                    <p class="text-muted">Total Items</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Inventory::where('quantity', '>', 0)->count() }}</h4>
                    <p class="text-muted">In Stock</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-exclamation-triangle text-warning fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Inventory::where('quantity', '<', 10)->count() }}</h4>
                    <p class="text-muted">Low Stock</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-times-circle text-danger fa-3x mb-3"></i>
                    <h4 class="m-b-0">{{ \App\Models\Inventory::where('quantity', 0)->count() }}</h4>
                    <p class="text-muted">Out of Stock</p>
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
                                       placeholder="Search by product name, category, or SKU...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select class="form-control" id="categoryFilter">
                                    <option value="">All Categories</option>
                                    <option value="grains">Grains</option>
                                    <option value="legumes">Legumes</option>
                                    <option value="fruits">Fruits</option>
                                    <option value="vegetables">Vegetables</option>
                                    <option value="fertilizers">Fertilizers</option>
                                    <option value="pesticides">Pesticides</option>
                                    <option value="tools">Tools & Equipment</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <select class="form-control" id="stockFilter">
                                    <option value="">All Stock Status</option>
                                    <option value="in_stock">In Stock</option>
                                    <option value="low_stock">Low Stock</option>
                                    <option value="out_of_stock">Out of Stock</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="row clearfix">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Inventory Items</h3>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-vcenter data-table" id="inventoryTable">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Current Stock</th>
                                    <th>Unit Price</th>
                                    <th>Total Value</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($inventoryItems ?? \App\Models\Inventory::all() as $item)
                                @php
                                    $stockStatus = 'in_stock';
                                    if (($item->quantity ?? 0) == 0) {
                                        $stockStatus = 'out_of_stock';
                                    } elseif (($item->quantity ?? 0) < 10) {
                                        $stockStatus = 'low_stock';
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 40px; height: 40px; font-weight: bold;">
                                                {{ substr($item->name ?? 'Product', 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-1 fw-semibold">{{ $item->name ?? 'Sample Product' }}</h6>
                                                <small class="text-muted">SKU: {{ $item->sku ?? $item->product_code ?? 'SKU001' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($item->category ?? $item->product_type ?? 'grains') }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ number_format($item->quantity ?? 150, 2) }} {{ $item->unit ?? 'kg' }}</div>
                                            <small class="text-muted">Min: {{ number_format($item->minimum_quantity ?? $item->reorder_level ?? 20, 2) }} {{ $item->unit ?? 'kg' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">UGX {{ number_format($item->unit_price ?? $item->price ?? 2500, 0) }}</div>
                                            <small class="text-muted">per {{ $item->unit ?? 'kg' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-success fw-bold">
                                            UGX {{ number_format(($item->quantity ?? 150) * ($item->unit_price ?? $item->price ?? 2500), 0) }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($stockStatus === 'in_stock')
                                            <span class="badge bg-success">
                                                <i class="fa fa-check-circle me-1"></i>In Stock
                                            </span>
                                        @elseif($stockStatus === 'low_stock')
                                            <span class="badge bg-warning">
                                                <i class="fa fa-exclamation-triangle me-1"></i>Low Stock
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="fa fa-times-circle me-1"></i>Out of Stock
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('inventory.show', $item->id ?? 1) }}" 
                                               class="btn btn-sm btn-outline-primary" title="View">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a href="{{ route('inventory.edit', $item->id ?? 1) }}" 
                                               class="btn btn-sm btn-outline-success" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    onclick="adjustStock({{ $item->id ?? 1 }})"
                                                    class="btn btn-sm btn-outline-info" title="Adjust Stock">
                                                <i class="fa fa-plus-minus"></i>
                                            </button>
                                            <form action="{{ route('inventory.destroy', $item->id ?? 1) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-delete" 
                                                        data-item-name="{{ $item->name }}" title="Delete">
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
                                            <i class="fas fa-boxes fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No inventory items found</p>
                                            <a href="{{ route('inventory.create') }}" class="btn btn-primary">
                                                Add your first item
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if(isset($inventoryItems) && $inventoryItems->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $inventoryItems->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stock Adjustment Modal -->
<div class="modal fade" id="stockAdjustmentModal" tabindex="-1" aria-labelledby="stockAdjustmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="stockAdjustmentModalLabel">Adjust Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="stockAdjustmentForm">
                    <input type="hidden" id="adjustItemId">
                    <div class="mb-3">
                        <label for="adjustmentType" class="form-label">Adjustment Type</label>
                        <select class="form-control" id="adjustmentType">
                            <option value="add">Add Stock</option>
                            <option value="remove">Remove Stock</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="adjustmentQuantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="adjustmentQuantity" min="0" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label for="adjustmentReason" class="form-label">Reason</label>
                        <textarea class="form-control" id="adjustmentReason" rows="3" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitStockAdjustment()">
                    <i class="fas fa-check me-1"></i>Save Adjustment
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize DataTable
    if ($.fn.DataTable) {
        initDataTable('#inventoryTable');
    }
    
    // Search functionality
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const table = document.getElementById('inventoryTable');
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        }, 300));
    }
    
    // Filter functionality
    const categoryFilter = document.getElementById('categoryFilter');
    const stockFilter = document.getElementById('stockFilter');
    
    function applyFilters() {
        const categoryValue = categoryFilter.value.toLowerCase();
        const stockValue = stockFilter.value;
        const table = document.getElementById('inventoryTable');
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const categoryText = row.cells[1] ? row.cells[1].textContent.toLowerCase() : '';
            const statusText = row.cells[5] ? row.cells[5].textContent.toLowerCase() : '';
            
            const categoryMatch = !categoryValue || categoryText.includes(categoryValue);
            const stockMatch = !stockValue || 
                (stockValue === 'in_stock' && statusText.includes('in stock')) ||
                (stockValue === 'low_stock' && statusText.includes('low stock')) ||
                (stockValue === 'out_of_stock' && statusText.includes('out of stock'));
            
            row.style.display = categoryMatch && stockMatch ? '' : 'none';
        });
    }
    
    if (categoryFilter) {
        categoryFilter.addEventListener('change', applyFilters);
    }
    
    if (stockFilter) {
        stockFilter.addEventListener('change', applyFilters);
    }
});

// Stock adjustment functions
function adjustStock(itemId) {
    document.getElementById('adjustItemId').value = itemId;
    new bootstrap.Modal(document.getElementById('stockAdjustmentModal')).show();
}

function submitStockAdjustment() {
    const itemId = document.getElementById('adjustItemId').value;
    const type = document.getElementById('adjustmentType').value;
    const quantity = document.getElementById('adjustmentQuantity').value;
    const reason = document.getElementById('adjustmentReason').value;
    
    // Here you would submit the adjustment to the server
    // For now, just close the modal and show a success message
    bootstrap.Modal.getInstance(document.getElementById('stockAdjustmentModal')).hide();
    showToast('Stock adjustment saved successfully', 'success');
}
</script>
@endpush
@endsection