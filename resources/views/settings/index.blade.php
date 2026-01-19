@extends('layouts.admin')

@section('title', 'System Settings')

@section('content')
<div class="container-fluid">
    <!-- Block Header -->
    <div class="block-header">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12">
                <h2>System Settings</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i></a></li>
                    <li class="breadcrumb-item active">Settings</li>
                </ul>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="d-flex flex-row-reverse">
                    <div class="page_action">
                        <button type="button" class="btn btn-success" onclick="saveSettings()">
                            <i class="fa fa-save"></i> Save Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="settingsForm" method="POST" action="{{ route('settings.update') }}">
        @csrf
        @method('PUT')
        
        <!-- General Settings -->
        <div class="row clearfix">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fa fa-cogs me-2"></i>General Settings</h3>
                        <p class="text-muted small mb-0">Basic system configuration</p>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="company_name" class="form-label">Company Name</label>
                                    <input type="text" 
                                           name="company_name" 
                                           id="company_name" 
                                           value="Agricultural Business Management"
                                           class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="company_email" class="form-label">Company Email</label>
                                    <input type="email" 
                                           name="company_email" 
                                           id="company_email" 
                                           value="info@agribusiness.com"
                                           class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="company_phone" class="form-label">Company Phone</label>
                                    <input type="text" 
                                           name="company_phone" 
                                           id="company_phone" 
                                           value="+256 700 000000"
                                           class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="default_currency" class="form-label">Default Currency</label>
                                    <select name="default_currency" id="default_currency" class="form-control">
                                        <option value="UGX" selected>UGX - Ugandan Shilling</option>
                                        <option value="USD">USD - US Dollar</option>
                                        <option value="EUR">EUR - Euro</option>
                                        <option value="KES">KES - Kenyan Shilling</option>
                                        <option value="TZS">TZS - Tanzanian Shilling</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label for="company_address" class="form-label">Company Address</label>
                                    <textarea name="company_address" 
                                              id="company_address" 
                                              rows="3"
                                              class="form-control">Kampala, Uganda</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Business Settings -->
        <div class="row clearfix">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fa fa-briefcase me-2"></i>Business Settings</h3>
                        <p class="text-muted small mb-0">Configure business-specific settings</p>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="default_interest_rate" class="form-label">Default Interest Rate (%)</label>
                                    <input type="number" 
                                           name="default_interest_rate" 
                                           id="default_interest_rate" 
                                           value="15"
                                           step="0.5"
                                           min="1"
                                           max="50"
                                           class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="max_loan_amount" class="form-label">Maximum Loan Amount (UGX)</label>
                                    <input type="number" 
                                           name="max_loan_amount" 
                                           id="max_loan_amount" 
                                           value="10000000"
                                           step="100000"
                                           min="100000"
                                           class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="min_loan_amount" class="form-label">Minimum Loan Amount (UGX)</label>
                                    <input type="number" 
                                           name="min_loan_amount" 
                                           id="min_loan_amount" 
                                           value="50000"
                                           step="10000"
                                           min="10000"
                                           class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="tax_rate" class="form-label">Tax Rate (%)</label>
                                    <input type="number" 
                                           name="tax_rate" 
                                           id="tax_rate" 
                                           value="18"
                                           step="0.1"
                                           min="0"
                                           max="100"
                                           class="form-control">
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Toggle Settings -->
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-3">System Preferences</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="auto_approve_loans" name="auto_approve_loans" value="1">
                                            <label class="form-check-label" for="auto_approve_loans">
                                                <strong>Auto-approve small loans</strong><br>
                                                <small class="text-muted">Automatically approve loans under a certain amount</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="email_notifications" name="email_notifications" value="1" checked>
                                            <label class="form-check-label" for="email_notifications">
                                                <strong>Email notifications</strong><br>
                                                <small class="text-muted">Send email notifications for important events</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="sms_notifications" name="sms_notifications" value="1">
                                            <label class="form-check-label" for="sms_notifications">
                                                <strong>SMS notifications</strong><br>
                                                <small class="text-muted">Send SMS notifications to farmers</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="maintenance_mode" name="maintenance_mode" value="1">
                                            <label class="form-check-label text-danger" for="maintenance_mode">
                                                <strong>Maintenance mode</strong><br>
                                                <small class="text-muted">Put the system in maintenance mode</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Information -->
        <div class="row clearfix">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fa fa-info-circle me-2"></i>System Information</h3>
                        <p class="text-muted small mb-0">Current system status and information</p>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <i class="fas fa-code-branch text-primary fa-2x mb-2"></i>
                                        <h5 class="card-title">System Version</h5>
                                        <p class="card-text text-primary fw-bold">v1.0.0</p>
                                        <small class="text-muted">Released: December 2024</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <i class="fas fa-database text-success fa-2x mb-2"></i>
                                        <h5 class="card-title">Database</h5>
                                        <p class="card-text text-success fw-bold">MySQL {{ DB::select('SELECT VERSION() as version')[0]->version }}</p>
                                        <small class="text-muted">Status: Connected</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <i class="fas fa-server text-info fa-2x mb-2"></i>
                                        <h5 class="card-title">Laravel Version</h5>
                                        <p class="card-text text-info fw-bold">{{ app()->version() }}</p>
                                        <small class="text-muted">PHP {{ PHP_VERSION }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="row clearfix">
            <div class="col-12">
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h3 class="card-title mb-0"><i class="fa fa-exclamation-triangle me-2"></i>Danger Zone</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-danger mb-4">Irreversible and destructive actions. Please proceed with caution.</p>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h5 class="text-danger mb-1">Clear all data</h5>
                                        <small class="text-muted">Permanently delete all farmers, loans, and transactions</small>
                                    </div>
                                    <button type="button" 
                                            class="btn btn-danger btn-sm"
                                            onclick="confirmDataClear()">
                                        Clear Data
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h5 class="text-danger mb-1">Reset system</h5>
                                        <small class="text-muted">Reset all settings to default values</small>
                                    </div>
                                    <button type="button" 
                                            class="btn btn-danger btn-sm"
                                            onclick="confirmSystemReset()">
                                        Reset System
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function saveSettings() {
        // Show loading state
        const saveBtn = document.querySelector('[onclick="saveSettings()"]');
        const originalText = saveBtn.innerHTML;
        saveBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Saving...';
        saveBtn.disabled = true;
        
        // Submit the form
        document.getElementById('settingsForm').submit();
    }
    
    function confirmDataClear() {
        showConfirmationModal(
            '⚠️ WARNING: This will permanently delete ALL data including farmers, loans, purchases, sales, and transactions. This action CANNOT be undone! Click confirm to proceed.',
            () => {
                showLoadingModal();
                showToast('Data clearing would be initiated here. In production, this would send a request to clear all data.', 'info', 'Demo Mode');
                // TODO: Implement actual data clearing endpoint
                setTimeout(hideLoadingModal, 2000);
            }
        );
    }
    
    function confirmSystemReset() {
        showConfirmationModal(
            'Are you sure you want to reset all system settings to their default values? This will not delete your data, but will restore all configuration settings to defaults.',
            () => {
                showLoadingModal();
                showToast('System reset would be initiated here. In production, this would reset all settings to defaults.', 'info', 'Demo Mode');
                // TODO: Implement actual system reset endpoint
                setTimeout(hideLoadingModal, 2000);
            }
        );
    }

    // Auto-save settings when inputs change
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                // Add visual indicator that settings have changed
                const saveBtn = document.querySelector('[onclick="saveSettings()"]');
                if (!saveBtn.classList.contains('btn-warning')) {
                    saveBtn.classList.remove('btn-success');
                    saveBtn.classList.add('btn-warning');
                    saveBtn.innerHTML = '<i class="fa fa-exclamation-circle"></i> Save Changes';
                }
            });
        });

        // Initialize tooltips
        if (typeof bootstrap !== 'undefined') {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
    });
</script>
@endpush
@endsection