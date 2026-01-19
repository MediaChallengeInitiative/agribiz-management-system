<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                    Create New Loan
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    Process a new loan application for a farmer
                </p>
            </div>
            <div>
                <a href="{{ route('loans.index') }}" 
                   class="inline-flex items-center px-4 py-2.5 bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 text-sm font-medium rounded-xl transition-all duration-200 space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Loans</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <form action="{{ route('loans.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Farmer Selection -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Farmer Selection</h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Select the farmer applying for the loan</p>
                </div>

                <div class="p-6">
                    <div>
                        <label for="farmer_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Farmer <span class="text-red-500">*</span>
                        </label>
                        <select name="farmer_id" 
                                id="farmer_id"
                                class="w-full px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200"
                                required>
                            <option value="">Select farmer</option>
                            @foreach(\App\Models\Farmer::where('status', 'active')->with('branch')->get() as $farmer)
                                <option value="{{ $farmer->id }}" {{ old('farmer_id') == $farmer->id ? 'selected' : '' }}>
                                    {{ $farmer->name }} ({{ $farmer->farmer_id }}) - {{ $farmer->branch->name ?? 'No Branch' }}
                                </option>
                            @endforeach
                        </select>
                        @error('farmer_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Loan Details -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Loan Details</h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Enter the loan amount and terms</p>
                </div>

                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="loan_number" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Loan Number <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="loan_number" 
                                   id="loan_number" 
                                   value="{{ old('loan_number', 'LN' . date('Ymd') . rand(1000, 9999)) }}"
                                   class="w-full px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200"
                                   placeholder="Auto-generated loan number"
                                   required>
                            @error('loan_number')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="amount" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Loan Amount (UGX) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" 
                                   name="amount" 
                                   id="amount" 
                                   value="{{ old('amount') }}"
                                   step="1000"
                                   min="50000"
                                   class="w-full px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200"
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
                                   value="{{ old('interest_rate', '15') }}"
                                   step="0.5"
                                   min="1"
                                   max="50"
                                   class="w-full px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200"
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
                                       value="{{ old('duration', '12') }}"
                                       min="1"
                                       max="60"
                                       class="flex-1 px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200"
                                       placeholder="12"
                                       required>
                                <select name="duration_unit" 
                                        class="px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200">
                                    <option value="months" {{ old('duration_unit', 'months') == 'months' ? 'selected' : '' }}>Months</option>
                                    <option value="years" {{ old('duration_unit') == 'years' ? 'selected' : '' }}>Years</option>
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
                                    class="w-full px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200"
                                    required>
                                <option value="">Select purpose</option>
                                <option value="seeds_purchase" {{ old('purpose') == 'seeds_purchase' ? 'selected' : '' }}>Seeds Purchase</option>
                                <option value="fertilizer_purchase" {{ old('purpose') == 'fertilizer_purchase' ? 'selected' : '' }}>Fertilizer Purchase</option>
                                <option value="equipment_purchase" {{ old('purpose') == 'equipment_purchase' ? 'selected' : '' }}>Equipment Purchase</option>
                                <option value="land_preparation" {{ old('purpose') == 'land_preparation' ? 'selected' : '' }}>Land Preparation</option>
                                <option value="livestock_purchase" {{ old('purpose') == 'livestock_purchase' ? 'selected' : '' }}>Livestock Purchase</option>
                                <option value="working_capital" {{ old('purpose') == 'working_capital' ? 'selected' : '' }}>Working Capital</option>
                                <option value="other" {{ old('purpose') == 'other' ? 'selected' : '' }}>Other</option>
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
                                    class="w-full px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:ring-indigo-400 dark:focus:border-indigo-400 transition-colors duration-200">
                                <option value="">No collateral</option>
                                <option value="land_title" {{ old('collateral') == 'land_title' ? 'selected' : '' }}>Land Title</option>
                                <option value="livestock" {{ old('collateral') == 'livestock' ? 'selected' : '' }}>Livestock</option>
                                <option value="equipment" {{ old('collateral') == 'equipment' ? 'selected' : '' }}>Farm Equipment</option>
                                <option value="crops" {{ old('collateral') == 'crops' ? 'selected' : '' }}>Future Crops</option>
                                <option value="guarantor" {{ old('collateral') == 'guarantor' ? 'selected' : '' }}>Guarantor</option>
                                <option value="other" {{ old('collateral') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('collateral')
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
                                  placeholder="Enter any additional notes about this loan application">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Loan Calculation Summary -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-slate-800 dark:to-slate-700 rounded-2xl border border-blue-200 dark:border-slate-600 p-6">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-4">Loan Calculation Summary</h3>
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
                        class="inline-flex items-center px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl shadow-sm hover:shadow-md transition-all duration-200 space-x-2">
                    <i class="fas fa-save"></i>
                    <span>Create Loan</span>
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