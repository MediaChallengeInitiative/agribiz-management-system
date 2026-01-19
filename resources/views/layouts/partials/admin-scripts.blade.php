<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Toastr JS -->
<script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4/dist/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/dist/toastr.min.css">

<!-- Global JavaScript Functions -->
<script>
// Toast notification system
window.showToast = function(message, type = 'info', title = '') {
    toastr.options = {
        closeButton: true,
        debug: false,
        newestOnTop: true,
        progressBar: true,
        positionClass: 'toast-top-right',
        preventDuplicates: false,
        onclick: null,
        showDuration: '300',
        hideDuration: '1000',
        timeOut: '5000',
        extendedTimeOut: '1000',
        showEasing: 'swing',
        hideEasing: 'linear',
        showMethod: 'fadeIn',
        hideMethod: 'fadeOut'
    };

    switch(type) {
        case 'success':
            toastr.success(message, title);
            break;
        case 'error':
            toastr.error(message, title);
            break;
        case 'warning':
            toastr.warning(message, title);
            break;
        case 'info':
        default:
            toastr.info(message, title);
            break;
    }
};

// Show success modal
window.showSuccessModal = function(message) {
    document.getElementById('successMessage').textContent = message;
    new bootstrap.Modal(document.getElementById('successModal')).show();
};

// Show error modal
window.showErrorModal = function(message) {
    document.getElementById('errorMessage').textContent = message;
    new bootstrap.Modal(document.getElementById('errorModal')).show();
};

// Show loading modal
window.showLoadingModal = function() {
    new bootstrap.Modal(document.getElementById('loadingModal')).show();
};

// Hide loading modal
window.hideLoadingModal = function() {
    const modal = bootstrap.Modal.getInstance(document.getElementById('loadingModal'));
    if (modal) {
        modal.hide();
    }
};

// Confirmation dialog
window.showConfirmationModal = function(message, callback) {
    document.getElementById('confirmationMessage').textContent = message;
    const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));
    
    const confirmButton = document.getElementById('confirmButton');
    const newConfirmButton = confirmButton.cloneNode(true);
    confirmButton.parentNode.replaceChild(newConfirmButton, confirmButton);
    
    newConfirmButton.addEventListener('click', function() {
        modal.hide();
        if (callback) callback();
    });
    
    modal.show();
};

// Initialize DataTables with common settings
window.initDataTable = function(tableId, options = {}) {
    const defaultOptions = {
        responsive: true,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        language: {
            search: "Search:",
            searchPlaceholder: "Search records...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            infoEmpty: "Showing 0 to 0 of 0 entries",
            infoFiltered: "(filtered from _MAX_ total entries)",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        },
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        processing: true,
        ...options
    };
    
    return $(tableId).DataTable(defaultOptions);
};

// Initialize Select2 with common settings
window.initSelect2 = function(selector, options = {}) {
    const defaultOptions = {
        theme: 'bootstrap-5',
        placeholder: 'Select an option...',
        allowClear: true,
        ...options
    };
    
    return $(selector).select2(defaultOptions);
};

// Format currency
window.formatCurrency = function(amount, currency = 'UGX') {
    return new Intl.NumberFormat('en-UG', {
        style: 'currency',
        currency: currency,
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(amount);
};

// Format number
window.formatNumber = function(number) {
    return new Intl.NumberFormat('en-UG').format(number);
};

// Format date
window.formatDate = function(date, options = {}) {
    const defaultOptions = {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        ...options
    };
    
    return new Date(date).toLocaleDateString('en-UG', defaultOptions);
};

// Copy to clipboard
window.copyToClipboard = function(text) {
    navigator.clipboard.writeText(text).then(function() {
        showToast('Copied to clipboard!', 'success');
    }).catch(function() {
        showToast('Failed to copy to clipboard', 'error');
    });
};

// Debounce function for search inputs
window.debounce = function(func, wait, immediate) {
    let timeout;
    return function executedFunction() {
        const context = this;
        const args = arguments;
        const later = function() {
            timeout = null;
            if (!immediate) func.apply(context, args);
        };
        const callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
        if (callNow) func.apply(context, args);
    };
};

// Form validation helper
window.validateForm = function(formElement) {
    const form = formElement;
    let isValid = true;
    
    // Check required fields
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    return isValid;
};

// Auto-save functionality
window.enableAutoSave = function(formSelector, saveUrl, interval = 30000) {
    const form = document.querySelector(formSelector);
    if (!form) return;
    
    let saveTimeout;
    let hasChanges = false;
    
    const saveData = () => {
        if (!hasChanges) return;
        
        const formData = new FormData(form);
        
        fetch(saveUrl, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Draft saved automatically', 'info');
                hasChanges = false;
            }
        })
        .catch(error => {
            console.error('Auto-save failed:', error);
        });
    };
    
    // Mark form as changed when inputs change
    form.addEventListener('input', () => {
        hasChanges = true;
        clearTimeout(saveTimeout);
        saveTimeout = setTimeout(saveData, interval);
    });
    
    // Save before leaving page
    window.addEventListener('beforeunload', (e) => {
        if (hasChanges) {
            saveData();
        }
    });
};

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function(popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
});

// Handle delete confirmations
document.addEventListener('click', function(e) {
    if (e.target.matches('.btn-delete, .delete-btn') || e.target.closest('.btn-delete, .delete-btn')) {
        e.preventDefault();
        const button = e.target.matches('.btn-delete, .delete-btn') ? e.target : e.target.closest('.btn-delete, .delete-btn');
        const form = button.closest('form');
        const itemName = button.dataset.itemName || 'this item';
        
        showConfirmationModal(
            `Are you sure you want to delete ${itemName}? This action cannot be undone.`,
            () => {
                if (form) {
                    showLoadingModal();
                    form.submit();
                }
            }
        );
    }
});

// Handle AJAX form submissions
document.addEventListener('submit', function(e) {
    if (e.target.matches('.ajax-form')) {
        e.preventDefault();
        const form = e.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Disable submit button and show loading
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Processing...';
        
        const formData = new FormData(form);
        
        fetch(form.action, {
            method: form.method,
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message || 'Operation completed successfully!', 'success');
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else if (data.reload) {
                    window.location.reload();
                }
            } else {
                showToast(data.message || 'An error occurred', 'error');
            }
        })
        .catch(error => {
            console.error('Form submission error:', error);
            showToast('An unexpected error occurred', 'error');
        })
        .finally(() => {
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    }
});

// Initialize common components
document.addEventListener('DOMContentLoaded', function() {
    // Initialize DataTables for tables with .data-table class
    document.querySelectorAll('.data-table').forEach(table => {
        initDataTable(`#${table.id}`);
    });
    
    // Initialize Select2 for selects with .select2 class
    initSelect2('.select2');
    
    // Auto-focus first input in modals
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('shown.bs.modal', function() {
            const firstInput = modal.querySelector('input:not([type="hidden"]), select, textarea');
            if (firstInput) {
                firstInput.focus();
            }
        });
    });
    
    // Auto-resize textareas
    document.querySelectorAll('textarea[data-auto-resize]').forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    });
    
    // Handle search inputs with debounce
    document.querySelectorAll('input[data-search]').forEach(input => {
        const searchUrl = input.dataset.search;
        const targetElement = document.querySelector(input.dataset.target);
        
        if (searchUrl && targetElement) {
            const debouncedSearch = debounce(function() {
                const query = input.value;
                
                fetch(`${searchUrl}?q=${encodeURIComponent(query)}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    targetElement.innerHTML = data.html || '';
                })
                .catch(error => {
                    console.error('Search error:', error);
                });
            }, 300);
            
            input.addEventListener('input', debouncedSearch);
        }
    });
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + K for search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        const searchInput = document.querySelector('input[type="search"]');
        if (searchInput) {
            searchInput.focus();
        }
    }
    
    // Ctrl/Cmd + N for quick actions
    if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
        e.preventDefault();
        new bootstrap.Modal(document.getElementById('quickActionsModal')).show();
    }
    
    // Escape to close modals
    if (e.key === 'Escape') {
        // Close any open dropdowns
        document.querySelectorAll('.dropdown-menu.show').forEach(dropdown => {
            bootstrap.Dropdown.getInstance(dropdown.previousElementSibling)?.hide();
        });
    }
});

// Performance monitoring
window.addEventListener('load', function() {
    // Log page load time
    const loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
    console.log(`Page loaded in ${loadTime}ms`);
    
    // Monitor for slow operations
    let slowOperationCount = 0;
    const originalFetch = window.fetch;
    window.fetch = function(...args) {
        const start = performance.now();
        return originalFetch.apply(this, args).finally(() => {
            const duration = performance.now() - start;
            if (duration > 2000) { // 2 seconds threshold
                slowOperationCount++;
                console.warn(`Slow operation detected: ${duration.toFixed(2)}ms`);
            }
        });
    };
});
</script>

<!-- Laravel Flash Messages -->
@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('{{ session('success') }}', 'success');
        });
    </script>
@endif

@if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('{{ session('error') }}', 'error');
        });
    </script>
@endif

@if(session('warning'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('{{ session('warning') }}', 'warning');
        });
    </script>
@endif

@if(session('info'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('{{ session('info') }}', 'info');
        });
    </script>
@endif

<!-- Validation Errors -->
@if($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @foreach($errors->all() as $error)
                showToast('{{ $error }}', 'error');
            @endforeach
        });
    </script>
@endif

<!-- Page-specific scripts -->
@stack('scripts')