<!-- Confirmation Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="confirmationModalLabel">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-15 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                            <i class="fas fa-exclamation-triangle text-warning fs-5"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-2 fw-semibold text-dark">Are you sure you want to proceed?</p>
                        <p class="mb-0 text-muted small" id="confirmationMessage">This action cannot be undone.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmButton">
                    <i class="fas fa-check me-1"></i>Yes, Proceed
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 bg-transparent shadow-none">
            <div class="modal-body text-center py-5">
                <div class="bg-white rounded-3 p-4 shadow-lg d-inline-block">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="fw-semibold text-dark">Processing...</div>
                    <div class="text-muted small mt-1">Please wait</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-success" id="successModalLabel">
                    <i class="fas fa-check-circle me-2"></i>Success!
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-15 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                            <i class="fas fa-check text-success fs-5"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 text-dark" id="successMessage">Operation completed successfully!</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">
                    <i class="fas fa-check me-1"></i>OK
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger" id="errorModalLabel">
                    <i class="fas fa-exclamation-circle me-2"></i>Error
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <div class="bg-danger bg-opacity-15 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                            <i class="fas fa-times text-danger fs-5"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-2 fw-semibold text-dark">Something went wrong</p>
                        <p class="mb-0 text-muted small" id="errorMessage">An unexpected error occurred. Please try again.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Modal -->
<div class="modal fade" id="quickActionsModal" tabindex="-1" aria-labelledby="quickActionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="quickActionsModalLabel">
                    <i class="fas fa-bolt me-2 text-warning"></i>Quick Actions
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <div class="row g-3">
                    <div class="col-6 col-md-4">
                        <a href="{{ route('farmers.create') }}" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3" data-bs-dismiss="modal">
                            <i class="fas fa-user-plus fs-3 mb-2"></i>
                            <span class="fw-semibold">New Farmer</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="{{ route('loans.create') }}" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3" data-bs-dismiss="modal">
                            <i class="fas fa-hand-holding-usd fs-3 mb-2"></i>
                            <span class="fw-semibold">New Loan</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="{{ route('purchases.create') }}" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3" data-bs-dismiss="modal">
                            <i class="fas fa-shopping-cart fs-3 mb-2"></i>
                            <span class="fw-semibold">Record Purchase</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="{{ route('sales.create') }}" class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3" data-bs-dismiss="modal">
                            <i class="fas fa-cash-register fs-3 mb-2"></i>
                            <span class="fw-semibold">Record Sale</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="{{ route('employees.create') }}" class="btn btn-outline-secondary w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3" data-bs-dismiss="modal">
                            <i class="fas fa-user-tie fs-3 mb-2"></i>
                            <span class="fw-semibold">New Employee</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-dark w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3" data-bs-dismiss="modal">
                            <i class="fas fa-chart-bar fs-3 mb-2"></i>
                            <span class="fw-semibold">View Reports</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>