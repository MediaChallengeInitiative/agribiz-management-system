@extends('layouts.admin')

@section('title', 'New Purchase')

@section('content')
<div class="container-fluid">
    <!-- Block Header -->
    <div class="block-header">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12">
                <h2>New Purchase</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('purchases.index') }}">Purchases</a></li>
                    <li class="breadcrumb-item active">New Purchase</li>
                </ul>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="d-flex flex-row-reverse">
                    <div class="page_action">
                        <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                            <i class="fa fa-arrow-left"></i> Back to Purchases
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm" class="needs-validation" novalidate>
        @csrf
        
        <div class="row clearfix">
            <!-- Basic Information -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fa fa-info-circle me-2"></i>Purchase Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="branch_id" class="form-label">Branch <span class="text-danger">*</span></label>
                                    <select name="branch_id" id="branch_id" class="form-control select2" required>
                                        <option value="">Select Branch</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ (auth()->user()->branch_id == $branch->id) ? 'selected' : '' }}>
                                                {{ $branch->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Please select a branch.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="farmer_id" class="form-label">Farmer <span class="text-danger">*</span></label>
                                    <select name="farmer_id" id="farmer_id" class="form-control select2" required>
                                        <option value="">Select Farmer</option>
                                        @foreach($farmers as $farmer)
                                            <option value="{{ $farmer->id }}" {{ ($selectedFarmer && $selectedFarmer->id == $farmer->id) ? 'selected' : '' }}>
                                                {{ $farmer->farmer_code }} - {{ $farmer->first_name }} {{ $farmer->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Please select a farmer.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="produce_type_id" class="form-label">Produce Type <span class="text-danger">*</span></label>
                                    <select name="produce_type_id" id="produce_type_id" class="form-control select2" required>
                                        <option value="">Select Produce Type</option>
                                        @foreach($produceTypes as $type)
                                            <option value="{{ $type->id }}" data-unit="{{ $type->unit }}" data-price="{{ $type->current_price }}">
                                                {{ $type->name }} @if($type->grade)({{ $type->grade }})@endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Please select a produce type.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="purchase_date" class="form-label">Purchase Date <span class="text-danger">*</span></label>
                                    <input type="date" name="purchase_date" id="purchase_date" class="form-control" 
                                           value="{{ old('purchase_date', date('Y-m-d')) }}" required>
                                    <div class="invalid-feedback">Please enter a valid purchase date.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="quantity" id="quantity" class="form-control" 
                                               step="0.01" min="0.01" value="{{ old('quantity') }}" required>
                                        <span class="input-group-text" id="unit-display">kg</span>
                                    </div>
                                    <div class="invalid-feedback">Please enter a valid quantity.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="unit_price" class="form-label">Unit Price (UGX) <span class="text-danger">*</span></label>
                                    <input type="number" name="unit_price" id="unit_price" class="form-control" 
                                           step="0.01" min="0.01" value="{{ old('unit_price') }}" required>
                                    <div class="invalid-feedback">Please enter a valid unit price.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="total_amount" class="form-label">Total Amount (UGX)</label>
                                    <input type="number" id="total_amount" class="form-control" readonly>
                                    <small class="text-muted">Automatically calculated</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="receipt_number" class="form-label">Receipt Number</label>
                                    <input type="text" name="receipt_number" id="receipt_number" class="form-control" 
                                           value="{{ old('receipt_number') }}" placeholder="Optional receipt reference">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea name="notes" id="notes" class="form-control" rows="3" 
                                              placeholder="Additional notes about this purchase">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loan Integration -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fa fa-link me-2"></i>Loan Integration</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="linked_to_loan" name="linked_to_loan" value="1">
                            <label class="form-check-label" for="linked_to_loan">
                                <strong>Link to Farmer's Loan</strong><br>
                                <small class="text-muted">Deduct purchase amount from active loan</small>
                            </label>
                        </div>

                        <div id="loan_selection" style="display: none;">
                            <div class="form-group mb-3">
                                <label for="loan_id" class="form-label">Select Loan</label>
                                <select name="loan_id" id="loan_id" class="form-control">
                                    <option value="">No active loans available</option>
                                </select>
                            </div>
                            <div id="loan_info" class="alert alert-info" style="display: none;">
                                <small><strong>Loan Balance:</strong> <span id="loan_balance">UGX 0</span></small>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <small>
                                <i class="fa fa-info-circle me-1"></i>
                                If linked to a loan, the purchase amount will be deducted from the farmer's outstanding loan balance.
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Quick Info -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fa fa-chart-line me-2"></i>Quick Info</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <small class="text-muted">Current Market Price:</small><br>
                            <span id="market_price" class="fw-bold text-success">Select produce type</span>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Unit:</small><br>
                            <span id="unit_info" class="fw-bold">Select produce type</span>
                        </div>
                        <hr>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fa fa-save me-1"></i> Record Purchase
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const branchSelect = document.getElementById('branch_id');
    const farmerSelect = document.getElementById('farmer_id');
    const produceTypeSelect = document.getElementById('produce_type_id');
    const quantityInput = document.getElementById('quantity');
    const unitPriceInput = document.getElementById('unit_price');
    const totalAmountInput = document.getElementById('total_amount');
    const linkedToLoanCheckbox = document.getElementById('linked_to_loan');
    const loanSelection = document.getElementById('loan_selection');
    const loanSelect = document.getElementById('loan_id');
    const loanInfo = document.getElementById('loan_info');
    const marketPrice = document.getElementById('market_price');
    const unitInfo = document.getElementById('unit_info');
    const unitDisplay = document.getElementById('unit-display');

    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        placeholder: function() {
            return $(this).data('placeholder') || 'Select an option...';
        },
        allowClear: true
    });

    // Branch change handler
    branchSelect.addEventListener('change', function() {
        const branchId = this.value;
        farmerSelect.innerHTML = '<option value="">Loading farmers...</option>';
        
        if (branchId) {
            fetch(`/purchases/farmers-for-branch?branch_id=${branchId}`)
                .then(response => response.json())
                .then(data => {
                    farmerSelect.innerHTML = '<option value="">Select Farmer</option>';
                    data.forEach(farmer => {
                        const option = new Option(farmer.text, farmer.id);
                        farmerSelect.add(option);
                    });
                })
                .catch(error => {
                    console.error('Error loading farmers:', error);
                    farmerSelect.innerHTML = '<option value="">Error loading farmers</option>';
                });
        }
    });

    // Farmer change handler
    farmerSelect.addEventListener('change', function() {
        const farmerId = this.value;
        loanSelect.innerHTML = '<option value="">Loading loans...</option>';
        
        if (farmerId && linkedToLoanCheckbox.checked) {
            fetch(`/purchases/loans-for-farmer?farmer_id=${farmerId}`)
                .then(response => response.json())
                .then(data => {
                    loanSelect.innerHTML = '<option value="">Select Loan</option>';
                    data.forEach(loan => {
                        const option = new Option(loan.text, loan.id);
                        option.dataset.balance = loan.balance;
                        loanSelect.add(option);
                    });
                })
                .catch(error => {
                    console.error('Error loading loans:', error);
                    loanSelect.innerHTML = '<option value="">Error loading loans</option>';
                });
        }
    });

    // Produce type change handler
    produceTypeSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const unit = selectedOption.dataset.unit || 'kg';
        const price = selectedOption.dataset.price || '0';
        
        unitDisplay.textContent = unit;
        unitInfo.textContent = unit;
        marketPrice.textContent = price ? `UGX ${numberFormat(price)}/${unit}` : 'Not set';
        
        // Auto-fill unit price with market price
        if (price && !unitPriceInput.value) {
            unitPriceInput.value = price;
            calculateTotal();
        }
    });

    // Loan toggle handler
    linkedToLoanCheckbox.addEventListener('change', function() {
        if (this.checked) {
            loanSelection.style.display = 'block';
            if (farmerSelect.value) {
                farmerSelect.dispatchEvent(new Event('change'));
            }
        } else {
            loanSelection.style.display = 'none';
            loanInfo.style.display = 'none';
        }
    });

    // Loan selection handler
    loanSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const balance = selectedOption.dataset.balance;
        
        if (balance) {
            document.getElementById('loan_balance').textContent = `UGX ${numberFormat(balance)}`;
            loanInfo.style.display = 'block';
        } else {
            loanInfo.style.display = 'none';
        }
    });

    // Calculate total amount
    function calculateTotal() {
        const quantity = parseFloat(quantityInput.value) || 0;
        const unitPrice = parseFloat(unitPriceInput.value) || 0;
        const total = quantity * unitPrice;
        
        totalAmountInput.value = total.toFixed(2);
    }

    // Bind calculation to input changes
    quantityInput.addEventListener('input', calculateTotal);
    unitPriceInput.addEventListener('input', calculateTotal);

    // Number formatting helper
    function numberFormat(number) {
        return new Intl.NumberFormat('en-UG').format(number);
    }

    // Form validation
    const form = document.getElementById('purchaseForm');
    form.addEventListener('submit', function(e) {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        form.classList.add('was-validated');
    });

    // Auto-trigger branch change if user has a default branch
    if (branchSelect.value) {
        branchSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endpush
@endsection