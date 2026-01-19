<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                    Edit Loan #{{ $loan->loan_number }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    Update loan details and terms
                </p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('loans.show', $loan) }}" 
                   class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-all duration-200 space-x-2">
                    <i class="fas fa-eye"></i>
                    <span>View Loan</span>
                </a>
                <a href="{{ route('loans.index') }}" 
                   class="inline-flex items-center px-4 py-2.5 bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 text-sm font-medium rounded-xl transition-all duration-200 space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Loans</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <form action="{{ route('loans.update', $loan) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Current Status -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-slate-800 dark:to-slate-700 rounded-2xl border border-blue-200 dark:border-slate-600 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Current Status</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Loan #{{ $loan->loan_number }}</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        @if($loan->status === 'active')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                <span class="w-2 h-2 mr-2 bg-blue-400 rounded-full"></span>
                                Active
                            </span>
                        @elseif($loan->status === 'pending')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">
                                <span class="w-2 h-2 mr-2 bg-amber-400 rounded-full"></span>
                                Pending
                            </span>
                        @elseif($loan->status === 'completed')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                                <span class="w-2 h-2 mr-2 bg-emerald-400 rounded-full"></span>
                                Completed
                            </span>
                        @elseif($loan->status === 'overdue')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                <span class="w-2 h-2 mr-2 bg-red-400 rounded-full animate-pulse"></span>
                                Overdue
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Farmer Information (Read-only) -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Farmer Information</h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">This information cannot be changed</p>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-slate-50 dark:bg-slate-900/50 rounded-xl p-4">
                            <p class="text-sm text-slate-600 dark:text-slate-400">Farmer Name</p>
                            <p class="text-lg font-medium text-slate-800 dark:text-slate-100">{{ $loan->farmer->name ?? 'Unknown' }}</p>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-900/50 rounded-xl p-4">
                            <p class="text-sm text-slate-600 dark:text-slate-400">Farmer ID</p>
                            <p class="text-lg font-medium text-slate-800 dark:text-slate-100">{{ $loan->farmer->farmer_id ?? 'N/A' }}</p>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-900/50 rounded-xl p-4">
                            <p class="text-sm text-slate-600 dark:text-slate-400">Phone Number</p>
                            <p class="text-lg font-medium text-slate-800 dark:text-slate-100">{{ $loan->farmer->phone ?? 'N/A' }}</p>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-900/50 rounded-xl p-4">
                            <p class="text-sm text-slate-600 dark:text-slate-400">Branch</p>
                            <p class="text-lg font-medium text-slate-800 dark:text-slate-100">{{ $loan->farmer->branch->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loan Details -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Loan Details</h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Update loan amount and terms</p>
                </div>

                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="amount" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Loan Amount (UGX) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" 
                                   name="amount" 
                                   id="amount" 
                                   value="{{ old('amount', $loan->amount) }}"
                                   step="1000"
                                   min="50000"
                                   {{ in_array($loan->status, ['completed', 'defaulted']) ? 'readonly' : '' }}
                                   class="w-full px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200 {{ in_array($loan->status, ['completed', 'defaulted']) ? 'bg-slate-100 dark:bg-slate-800' : '' }}"
                                   placeholder="1000000"
                                   required>
                            @error('amount')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="interest_rate" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Interest Rate (%) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" 
                                   name="interest_rate" 
                                   id="interest_rate" 
                                   value="{{ old('interest_rate', $loan->interest_rate) }}"
                                   step="0.5"
                                   min="1"
                                   max="50"
                                   {{ in_array($loan->status, ['completed', 'defaulted']) ? 'readonly' : '' }}
                                   class="w-full px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200 {{ in_array($loan->status, ['completed', 'defaulted']) ? 'bg-slate-100 dark:bg-slate-800' : '' }}"
                                   placeholder="15"
                                   required>
                            @error('interest_rate')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="duration" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Duration <span class="text-red-500">*</span>
                            </label>
                            <div class="flex space-x-2">
                                <input type="number" 
                                       name="duration" 
                                       id="duration" 
                                       value="{{ old('duration', $loan->duration) }}"
                                       min="1"
                                       max="60"
                                       {{ in_array($loan->status, ['completed', 'defaulted']) ? 'readonly' : '' }}
                                       class="flex-1 px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200 {{ in_array($loan->status, ['completed', 'defaulted']) ? 'bg-slate-100 dark:bg-slate-800' : '' }}"
                                       placeholder="12"
                                       required>
                                <select name="duration_unit" 
                                        {{ in_array($loan->status, ['completed', 'defaulted']) ? 'disabled' : '' }}
                                        class="px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200 {{ in_array($loan->status, ['completed', 'defaulted']) ? 'bg-slate-100 dark:bg-slate-800' : '' }}">
                                    <option value="months" {{ old('duration_unit', $loan->duration_unit) == 'months' ? 'selected' : '' }}>Months</option>
                                    <option value="years" {{ old('duration_unit', $loan->duration_unit) == 'years' ? 'selected' : '' }}>Years</option>
                                </select>
                            </div>
                            @error('duration')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="purpose" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Loan Purpose <span class="text-red-500">*</span>
                            </label>
                            <select name="purpose" 
                                    id="purpose"
                                    {{ in_array($loan->status, ['completed', 'defaulted']) ? 'disabled' : '' }}
                                    class="w-full px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200 {{ in_array($loan->status, ['completed', 'defaulted']) ? 'bg-slate-100 dark:bg-slate-800' : '' }}"
                                    required>
                                <option value="seeds_purchase" {{ old('purpose', $loan->purpose) == 'seeds_purchase' ? 'selected' : '' }}>Seeds Purchase</option>
                                <option value="fertilizer_purchase" {{ old('purpose', $loan->purpose) == 'fertilizer_purchase' ? 'selected' : '' }}>Fertilizer Purchase</option>
                                <option value="equipment_purchase" {{ old('purpose', $loan->purpose) == 'equipment_purchase' ? 'selected' : '' }}>Equipment Purchase</option>
                                <option value="land_preparation" {{ old('purpose', $loan->purpose) == 'land_preparation' ? 'selected' : '' }}>Land Preparation</option>
                                <option value="livestock_purchase" {{ old('purpose', $loan->purpose) == 'livestock_purchase' ? 'selected' : '' }}>Livestock Purchase</option>
                                <option value="working_capital" {{ old('purpose', $loan->purpose) == 'working_capital' ? 'selected' : '' }}>Working Capital</option>
                                <option value="other" {{ old('purpose', $loan->purpose) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('purpose')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="collateral" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Collateral Type
                            </label>
                            <select name="collateral" 
                                    id="collateral"
                                    {{ in_array($loan->status, ['completed', 'defaulted']) ? 'disabled' : '' }}
                                    class="w-full px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200 {{ in_array($loan->status, ['completed', 'defaulted']) ? 'bg-slate-100 dark:bg-slate-800' : '' }}">
                                <option value="">No collateral</option>
                                <option value="land_title" {{ old('collateral', $loan->collateral) == 'land_title' ? 'selected' : '' }}>Land Title</option>
                                <option value="livestock" {{ old('collateral', $loan->collateral) == 'livestock' ? 'selected' : '' }}>Livestock</option>
                                <option value="equipment" {{ old('collateral', $loan->collateral) == 'equipment' ? 'selected' : '' }}>Farm Equipment</option>
                                <option value="crops" {{ old('collateral', $loan->collateral) == 'crops' ? 'selected' : '' }}>Future Crops</option>
                                <option value="guarantor" {{ old('collateral', $loan->collateral) == 'guarantor' ? 'selected' : '' }}>Guarantor</option>
                                <option value="other" {{ old('collateral', $loan->collateral) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('collateral')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select name="status" 
                                    id="status"
                                    class="w-full px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200"
                                    required>
                                <option value="pending" {{ old('status', $loan->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="active" {{ old('status', $loan->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ old('status', $loan->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="overdue" {{ old('status', $loan->status) == 'overdue' ? 'selected' : '' }}>Overdue</option>
                                <option value="defaulted" {{ old('status', $loan->status) == 'defaulted' ? 'selected' : '' }}>Defaulted</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Additional Notes
                        </label>
                        <textarea name="notes" 
                                  id="notes" 
                                  rows="4"
                                  class="w-full px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200"
                                  placeholder="Enter any additional notes about this loan">{{ old('notes', $loan->notes) }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Loan Calculation Summary -->
            <div class="bg-gradient-to-br from-emerald-50 to-green-50 dark:from-slate-800 dark:to-slate-700 rounded-2xl border border-emerald-200 dark:border-slate-600 p-6">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-4">Updated Loan Calculation</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div class="bg-white dark:bg-slate-800 rounded-xl p-4">
                        <p class="text-slate-600 dark:text-slate-400">Principal Amount</p>
                        <p class="text-xl font-bold text-slate-800 dark:text-slate-100" id="principal-display">UGX 0</p>
                    </div>
                    <div class="bg-white dark:bg-slate-800 rounded-xl p-4">
                        <p class="text-slate-600 dark:text-slate-400">Total Interest</p>
                        <p class="text-xl font-bold text-emerald-600" id="interest-display">UGX 0</p>
                    </div>
                    <div class="bg-white dark:bg-slate-800 rounded-xl p-4">
                        <p class="text-slate-600 dark:text-slate-400">Total Repayment</p>
                        <p class="text-xl font-bold text-indigo-600" id="total-display">UGX 0</p>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('loans.index') }}" 
                   class="inline-flex items-center px-4 py-2.5 bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 text-sm font-medium rounded-xl transition-all duration-200">
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex items-center px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-xl shadow-sm hover:shadow-md transition-all duration-200 space-x-2">
                    <i class="fas fa-save"></i>
                    <span>Update Loan</span>
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function calculateLoan() {
            const amount = parseFloat(document.getElementById('amount').value) || 0;
            const rate = parseFloat(document.getElementById('interest_rate').value) || 0;
            const duration = parseInt(document.getElementById('duration').value) || 0;
            const unit = document.querySelector('select[name="duration_unit"]').value;
            
            let months = duration;
            if (unit === 'years') {
                months = duration * 12;
            }
            
            const totalInterest = (amount * rate * months) / (100 * 12);
            const totalRepayment = amount + totalInterest;
            
            document.getElementById('principal-display').textContent = 'UGX ' + new Intl.NumberFormat().format(amount);
            document.getElementById('interest-display').textContent = 'UGX ' + new Intl.NumberFormat().format(totalInterest);
            document.getElementById('total-display').textContent = 'UGX ' + new Intl.NumberFormat().format(totalRepayment);
        }
        
        document.getElementById('amount').addEventListener('input', calculateLoan);
        document.getElementById('interest_rate').addEventListener('input', calculateLoan);
        document.getElementById('duration').addEventListener('input', calculateLoan);
        document.querySelector('select[name="duration_unit"]').addEventListener('change', calculateLoan);
        
        // Initial calculation
        calculateLoan();
    </script>
    @endpush
</x-app-layout>