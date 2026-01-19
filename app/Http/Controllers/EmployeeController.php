<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Branch;
use App\Models\SalaryPayment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['branch', 'salaryPayments']);

        // Branch filtering for non-administrators
        if (auth()->user()->branch_id && !auth()->user()->hasRole('administrator')) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('first_name', 'like', "%{$searchTerm}%")
                  ->orWhere('last_name', 'like', "%{$searchTerm}%")
                  ->orWhere('employee_number', 'like', "%{$searchTerm}%")
                  ->orWhere('national_id', 'like', "%{$searchTerm}%")
                  ->orWhere('position', 'like', "%{$searchTerm}%")
                  ->orWhere('department', 'like', "%{$searchTerm}%");
            });
        }

        // Status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Department filter
        if ($request->has('department') && $request->department) {
            $query->where('department', $request->department);
        }

        // Position filter
        if ($request->has('position') && $request->position) {
            $query->where('position', $request->position);
        }

        // Branch filter
        if ($request->has('branch') && $request->branch) {
            $query->where('branch_id', $request->branch);
        }

        $employees = $query->latest()->paginate(15)->withQueryString();

        $branches = Branch::all();
        $departments = Employee::distinct()->pluck('department')->filter();
        $positions = Employee::distinct()->pluck('position')->filter();
        
        // Summary statistics
        $totalEmployees = $query->count();
        $activeEmployees = $query->clone()->where('status', 'active')->count();
        $totalMonthlySalaries = $query->clone()->where('status', 'active')->sum('base_salary');
        
        return view('employees.index', compact(
            'employees', 
            'branches', 
            'departments', 
            'positions',
            'totalEmployees',
            'activeEmployees',
            'totalMonthlySalaries'
        ));
    }

    public function create()
    {
        $branches = Branch::all();
        
        return view('employees.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'national_id' => 'required|string|unique:employees,national_id|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'base_salary' => 'required|numeric|min:0.01',
            'hire_date' => 'required|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        $data['status'] = 'active';

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('employees/photos', 'public');
            $data['photo_path'] = $photoPath;
        }

        $employee = Employee::create($data);

        return redirect()->route('employees.show', $employee)
                        ->with('success', 'Employee registered successfully.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['branch', 'salaryPayments.processor']);

        // Calculate statistics
        $totalSalaryPaid = $employee->getTotalSalaryPaid();
        $latestPayment = $employee->getLatestSalaryPayment();
        $monthlyPayments = $employee->salaryPayments()
                                  ->selectRaw('YEAR(payment_date) as year, MONTH(payment_date) as month, SUM(amount) as total')
                                  ->groupByRaw('YEAR(payment_date), MONTH(payment_date)')
                                  ->orderByRaw('YEAR(payment_date) DESC, MONTH(payment_date) DESC')
                                  ->take(12)
                                  ->get();

        // Recent salary payments
        $recentPayments = $employee->salaryPayments()->with('processor')->latest()->take(10)->get();

        // Check for unpaid months
        $currentMonth = date('n');
        $currentYear = date('Y');
        $hasCurrentMonthPayment = $employee->hasSalaryPaymentForMonth($currentMonth, $currentYear);

        return view('employees.show', compact(
            'employee', 
            'totalSalaryPaid', 
            'latestPayment',
            'monthlyPayments',
            'recentPayments',
            'hasCurrentMonthPayment',
            'currentMonth',
            'currentYear'
        ));
    }

    public function edit(Employee $employee)
    {
        $branches = Branch::all();
        
        return view('employees.edit', compact('employee', 'branches'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'national_id' => 'required|string|max:255|unique:employees,national_id,' . $employee->id,
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'base_salary' => 'required|numeric|min:0.01',
            'hire_date' => 'required|date',
            'termination_date' => 'nullable|date|after:hire_date',
            'status' => 'required|in:active,terminated',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('photo');

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($employee->photo_path) {
                Storage::disk('public')->delete($employee->photo_path);
            }
            
            $photoPath = $request->file('photo')->store('employees/photos', 'public');
            $data['photo_path'] = $photoPath;
        }

        $employee->update($data);

        return redirect()->route('employees.show', $employee)
                        ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        // Check if employee has salary payments
        if ($employee->salaryPayments()->count() > 0) {
            return redirect()->back()
                            ->with('error', 'Cannot delete employee with salary payment history.');
        }

        // Delete photo if exists
        if ($employee->photo_path) {
            Storage::disk('public')->delete($employee->photo_path);
        }

        $employee->delete();

        return redirect()->route('employees.index')
                        ->with('success', 'Employee deleted successfully.');
    }

    public function salaryPayments(Employee $employee)
    {
        $payments = $employee->salaryPayments()->with('processor')->latest()->paginate(15);
        
        return view('employees.salary-payments', compact('employee', 'payments'));
    }

    public function createSalaryPayment(Employee $employee)
    {
        // Check if employee is active
        if (!$employee->isActive()) {
            return redirect()->route('employees.show', $employee)
                            ->with('error', 'Cannot create salary payment for inactive employee.');
        }

        $currentMonth = date('n');
        $currentYear = date('Y');

        return view('employees.create-salary-payment', compact('employee', 'currentMonth', 'currentYear'));
    }

    public function storeSalaryPayment(Request $request, Employee $employee)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020|max:' . (date('Y') + 1),
            'payment_date' => 'required|date|before_or_equal:today',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Check if payment already exists for this month
        if ($employee->hasSalaryPaymentForMonth($request->month, $request->year)) {
            return redirect()->back()
                            ->withErrors(['month' => 'Salary payment already exists for this month and year.'])
                            ->withInput();
        }

        $paymentData = $request->all();
        $paymentData['employee_id'] = $employee->id;
        $paymentData['processed_by'] = auth()->id();

        $payment = SalaryPayment::create($paymentData);

        // Send salary payment notification
        $notificationService = new \App\Services\NotificationService();
        $notificationService->sendSalaryPaymentNotification($employee, $payment);

        return redirect()->route('employees.show', $employee)
                        ->with('success', 'Salary payment recorded successfully.');
    }

    public function export(Request $request)
    {
        $employees = Employee::with(['branch', 'salaryPayments'])
                           ->when($request->branch, function ($query, $branch) {
                               return $query->where('branch_id', $branch);
                           })
                           ->when($request->status, function ($query, $status) {
                               return $query->where('status', $status);
                           })
                           ->when($request->department, function ($query, $department) {
                               return $query->where('department', $department);
                           })
                           ->when($request->position, function ($query, $position) {
                               return $query->where('position', $position);
                           })
                           ->get();

        // Create CSV export
        $filename = 'employees_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($employees) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'Employee Number',
                'First Name',
                'Last Name',
                'National ID',
                'Phone',
                'Email',
                'Position',
                'Department',
                'Branch',
                'Base Salary',
                'Hire Date',
                'Termination Date',
                'Status',
                'Total Salary Paid'
            ]);

            // Data
            foreach ($employees as $employee) {
                fputcsv($file, [
                    $employee->employee_number,
                    $employee->first_name,
                    $employee->last_name,
                    $employee->national_id,
                    $employee->phone,
                    $employee->email,
                    $employee->position,
                    $employee->department,
                    $employee->branch->name,
                    $employee->base_salary,
                    $employee->hire_date->format('Y-m-d'),
                    $employee->termination_date?->format('Y-m-d') ?? '',
                    $employee->status,
                    $employee->getTotalSalaryPaid(),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function generatePayslip(Employee $employee, SalaryPayment $payment)
    {
        $pdfService = new \App\Services\PdfService();
        $html = $pdfService->generatePayslip($employee, $payment);
        
        return response($html)->header('Content-Type', 'text/html');
    }

    public function bulkSalaryPayment()
    {
        $branches = Branch::all();
        $currentMonth = date('n');
        $currentYear = date('Y');
        
        return view('employees.bulk-salary-payment', compact('branches', 'currentMonth', 'currentYear'));
    }

    public function processBulkSalaryPayment(Request $request)
    {
        $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020|max:' . (date('Y') + 1),
            'payment_date' => 'required|date|before_or_equal:today',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money',
            'employee_ids' => 'required|array|min:1',
            'employee_ids.*' => 'exists:employees,id',
        ]);

        $processedCount = 0;
        $errors = [];

        DB::transaction(function () use ($request, &$processedCount, &$errors) {
            foreach ($request->employee_ids as $employeeId) {
                $employee = Employee::find($employeeId);
                
                // Check if payment already exists
                if ($employee->hasSalaryPaymentForMonth($request->month, $request->year)) {
                    $errors[] = "Payment already exists for {$employee->full_name}";
                    continue;
                }

                // Create salary payment
                SalaryPayment::create([
                    'employee_id' => $employeeId,
                    'amount' => $employee->base_salary,
                    'month' => $request->month,
                    'year' => $request->year,
                    'payment_date' => $request->payment_date,
                    'payment_method' => $request->payment_method,
                    'processed_by' => auth()->id(),
                ]);

                $processedCount++;
            }
        });

        $message = "{$processedCount} salary payments processed successfully.";
        if (!empty($errors)) {
            $message .= " Errors: " . implode(', ', $errors);
        }

        return redirect()->route('employees.index')
                        ->with('success', $message);
    }

    public function ajaxEmployeesByBranch(Request $request)
    {
        $branchId = $request->get('branch_id');
        $month = $request->get('month');
        $year = $request->get('year');

        $employees = Employee::active()
                            ->when($branchId, function ($query, $branchId) {
                                return $query->where('branch_id', $branchId);
                            })
                            ->get()
                            ->filter(function ($employee) use ($month, $year) {
                                return !$employee->hasSalaryPaymentForMonth($month, $year);
                            });

        return response()->json($employees->map(function ($employee) {
            return [
                'id' => $employee->id,
                'employee_number' => $employee->employee_number,
                'name' => $employee->full_name,
                'position' => $employee->position,
                'department' => $employee->department,
                'base_salary' => $employee->base_salary,
            ];
        }));
    }
}
