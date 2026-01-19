<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Farmer;
use App\Models\LoanRepayment;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        // Optimized query with minimal eager loading
        $query = Loan::with(['farmer:id,farmer_code,first_name,last_name', 'branch:id,name', 'approvedBy:id,name'])
                     ->select('id', 'loan_number', 'farmer_id', 'branch_id', 'approved_by', 'amount', 'balance', 'status', 'type', 'issue_date', 'due_date', 'created_at');

        // Branch filtering for non-administrators (uses index)
        if (auth()->user()->branch_id && !auth()->user()->hasRole('administrator')) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        // Search functionality optimized
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            
            // First try direct loan number search (fastest)
            if (str_starts_with($searchTerm, 'LN-') || is_numeric($searchTerm)) {
                $query->where('loan_number', 'like', "%{$searchTerm}%");
            } else {
                // Then search farmers using join for better performance
                $query->join('farmers', 'loans.farmer_id', '=', 'farmers.id')
                      ->where(function ($q) use ($searchTerm) {
                          $q->where('farmers.farmer_code', 'like', "%{$searchTerm}%")
                            ->orWhere('farmers.first_name', 'like', "%{$searchTerm}%")
                            ->orWhere('farmers.last_name', 'like', "%{$searchTerm}%");
                      })
                      ->select('loans.*'); // Ensure we select loan fields
            }
        }

        // Status filter (uses index)
        if ($request->has('status') && $request->status) {
            $query->where('loans.status', $request->status);
        }

        // Type filter
        if ($request->has('type') && $request->type) {
            $query->where('loans.type', $request->type);
        }

        // Branch filter (uses index)
        if ($request->has('branch') && $request->branch) {
            $query->where('loans.branch_id', $request->branch);
        }

        // Date filter (uses index)
        if ($request->has('date_from') && $request->date_from) {
            $query->where('loans.issue_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->where('loans.issue_date', '<=', $request->date_to);
        }

        // Use index for ordering
        $loans = $query->orderBy('loans.created_at', 'desc')
                       ->paginate(15)
                       ->withQueryString();

        // Cache branches list
        $branches = cache()->remember('branches_list', 1800, function() {
            return Branch::select('id', 'name')->get();
        });
        
        // Optimized summary statistics using separate query to avoid conflicts
        $baseStatsQuery = Loan::query();
        
        // Apply same filters as main query for accurate stats
        if (auth()->user()->branch_id && !auth()->user()->hasRole('administrator')) {
            $baseStatsQuery->where('branch_id', auth()->user()->branch_id);
        }
        
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            if (str_starts_with($searchTerm, 'LN-') || is_numeric($searchTerm)) {
                $baseStatsQuery->where('loan_number', 'like', "%{$searchTerm}%");
            } else {
                $baseStatsQuery->join('farmers', 'loans.farmer_id', '=', 'farmers.id')
                              ->where(function ($q) use ($searchTerm) {
                                  $q->where('farmers.farmer_code', 'like', "%{$searchTerm}%")
                                    ->orWhere('farmers.first_name', 'like', "%{$searchTerm}%")
                                    ->orWhere('farmers.last_name', 'like', "%{$searchTerm}%");
                              });
            }
        }
        
        if ($request->has('status') && $request->status) {
            $baseStatsQuery->where('loans.status', $request->status);
        }
        
        if ($request->has('type') && $request->type) {
            $baseStatsQuery->where('loans.type', $request->type);
        }
        
        if ($request->has('branch') && $request->branch) {
            $baseStatsQuery->where('loans.branch_id', $request->branch);
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $baseStatsQuery->where('loans.issue_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $baseStatsQuery->where('loans.issue_date', '<=', $request->date_to);
        }
        
        $stats = $baseStatsQuery->selectRaw('
            COUNT(*) as total_loans,
            COALESCE(SUM(amount), 0) as total_amount,
            COALESCE(SUM(CASE WHEN status IN ("active", "partial", "overdue") THEN balance ELSE 0 END), 0) as outstanding_amount
        ')->first();
        
        return view('loans.index', compact('loans', 'branches') + $stats->toArray());
    }

    public function create(Request $request)
    {
        $farmers = [];
        $selectedFarmer = null;

        // If farmer_id is provided, pre-select the farmer
        if ($request->has('farmer_id')) {
            $selectedFarmer = Farmer::find($request->farmer_id);
        }

        $branches = Branch::all();
        
        return view('loans.create', compact('farmers', 'selectedFarmer', 'branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'farmer_id' => 'required|exists:farmers,id',
            'branch_id' => 'required|exists:branches,id',
            'type' => 'required|in:cash,input',
            'amount' => 'required|numeric|min:0.01',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after:issue_date',
            'repayment_terms' => 'required|in:cash,produce,mixed',
            'purpose' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Check farmer eligibility
        $farmer = Farmer::find($request->farmer_id);
        if (!$farmer->isActive()) {
            return redirect()->back()
                            ->withErrors(['farmer_id' => 'Selected farmer is not active.'])
                            ->withInput();
        }

        // Cross-branch loan verification
        $existingActiveLoans = Loan::where('farmer_id', $request->farmer_id)
                                  ->whereIn('status', ['active', 'partial', 'overdue'])
                                  ->count();

        if ($existingActiveLoans > 0) {
            return redirect()->back()
                            ->withErrors(['farmer_id' => 'Farmer has existing active loans. Please verify eligibility.'])
                            ->withInput();
        }

        $loanData = $request->all();
        $loanData['approved_by'] = auth()->id();
        $loanData['total_amount'] = $request->amount * (1 + ($request->interest_rate / 100));
        $loanData['balance'] = $loanData['total_amount'];

        $loan = Loan::create($loanData);

        // Send loan approval notification
        $notificationService = new \App\Services\NotificationService();
        $notificationService->sendLoanApprovalNotification($loan);

        return redirect()->route('loans.show', $loan)
                        ->with('success', 'Loan issued successfully.');
    }

    public function show(Loan $loan)
    {
        $loan->load(['farmer', 'branch', 'approvedBy', 'repayments.receiver', 'purchases']);

        // Calculate statistics
        $totalRepayments = $loan->repayments->sum('amount');
        $repaymentCount = $loan->repayments->count();
        $completionPercentage = $loan->completion_percentage;
        
        // Linked purchases
        $linkedPurchases = $loan->purchases;
        $totalLinkedPurchases = $linkedPurchases->sum('total_amount');

        return view('loans.show', compact(
            'loan', 
            'totalRepayments', 
            'repaymentCount', 
            'completionPercentage',
            'linkedPurchases',
            'totalLinkedPurchases'
        ));
    }

    public function edit(Loan $loan)
    {
        // Only allow editing of active loans
        if (!in_array($loan->status, ['active', 'partial'])) {
            return redirect()->route('loans.show', $loan)
                            ->with('error', 'Cannot edit loan with status: ' . $loan->status);
        }

        $branches = Branch::all();
        
        return view('loans.edit', compact('loan', 'branches'));
    }

    public function update(Request $request, Loan $loan)
    {
        // Only allow updating specific fields
        $request->validate([
            'due_date' => 'required|date|after:issue_date',
            'repayment_terms' => 'required|in:cash,produce,mixed',
            'purpose' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,partial,cleared,overdue,defaulted',
        ]);

        $loan->update($request->only(['due_date', 'repayment_terms', 'purpose', 'notes', 'status']));

        return redirect()->route('loans.show', $loan)
                        ->with('success', 'Loan updated successfully.');
    }

    public function repayments(Loan $loan)
    {
        $repayments = $loan->repayments()->with('receiver')->latest()->paginate(10);
        
        return view('loans.repayments', compact('loan', 'repayments'));
    }

    public function storeRepayment(Request $request, Loan $loan)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $loan->balance,
            'payment_method' => 'required|in:cash,produce,bank_transfer,mobile_money',
            'payment_date' => 'required|date|before_or_equal:today',
            'produce_type' => 'nullable|string|required_if:payment_method,produce',
            'produce_quantity' => 'nullable|numeric|min:0.01|required_if:payment_method,produce',
            'produce_price' => 'nullable|numeric|min:0.01|required_if:payment_method,produce',
            'notes' => 'nullable|string',
        ]);

        // Validate loan can receive repayments
        if (!$loan->canReceiveRepayment()) {
            return redirect()->back()
                            ->with('error', 'This loan cannot receive repayments.');
        }

        // For produce payments, calculate amount from quantity and price
        if ($request->payment_method === 'produce') {
            $calculatedAmount = $request->produce_quantity * $request->produce_price;
            if (abs($calculatedAmount - $request->amount) > 0.01) {
                return redirect()->back()
                                ->withErrors(['amount' => 'Amount must match produce quantity × price.'])
                                ->withInput();
            }
        }

        $repaymentData = $request->all();
        $repaymentData['loan_id'] = $loan->id;
        $repaymentData['received_by'] = auth()->id();

        $repayment = null;
        DB::transaction(function () use ($repaymentData, $loan, &$repayment) {
            // Create repayment record
            $repayment = LoanRepayment::create($repaymentData);
            
            // Update loan balance (handled automatically in LoanRepayment model)
        });

        // Send repayment receipt notification
        $notificationService = new \App\Services\NotificationService();
        $notificationService->sendRepaymentReceiptNotification($repayment);

        return redirect()->route('loans.show', $loan)
                        ->with('success', 'Repayment recorded successfully.');
    }

    public function destroy(Loan $loan)
    {
        // Only allow deletion if no repayments have been made
        if ($loan->repayments()->count() > 0) {
            return redirect()->back()
                            ->with('error', 'Cannot delete loan with existing repayments.');
        }

        $loan->delete();

        return redirect()->route('loans.index')
                        ->with('success', 'Loan deleted successfully.');
    }

    public function export(Request $request)
    {
        $loans = Loan::with(['farmer', 'branch', 'approvedBy'])
                    ->when($request->branch, function ($query, $branch) {
                        return $query->where('branch_id', $branch);
                    })
                    ->when($request->status, function ($query, $status) {
                        return $query->where('status', $status);
                    })
                    ->when($request->type, function ($query, $type) {
                        return $query->where('type', $type);
                    })
                    ->when($request->date_from, function ($query, $date) {
                        return $query->where('issue_date', '>=', $date);
                    })
                    ->when($request->date_to, function ($query, $date) {
                        return $query->where('issue_date', '<=', $date);
                    })
                    ->get();

        $format = $request->get('format', 'csv');

        if ($format === 'excel') {
            $excelService = new \App\Services\ExcelService();
            $content = $excelService->generateLoansExcel($loans);
            $filename = 'loans_export_' . now()->format('Y_m_d_H_i_s') . '.xls';
            return $excelService->downloadExcel($content, $filename);
        }

        // Create CSV export
        $filename = 'loans_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($loans) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'Loan Number',
                'Farmer Code',
                'Farmer Name',
                'Branch',
                'Type',
                'Amount',
                'Interest Rate',
                'Total Amount',
                'Amount Paid',
                'Balance',
                'Issue Date',
                'Due Date',
                'Status',
                'Repayment Terms',
                'Approved By',
                'Days Overdue'
            ]);

            // Data
            foreach ($loans as $loan) {
                fputcsv($file, [
                    $loan->loan_number,
                    $loan->farmer->farmer_code,
                    $loan->farmer->full_name,
                    $loan->branch->name,
                    $loan->type,
                    $loan->amount,
                    $loan->interest_rate,
                    $loan->total_amount,
                    $loan->amount_paid,
                    $loan->balance,
                    $loan->issue_date->format('Y-m-d'),
                    $loan->due_date->format('Y-m-d'),
                    $loan->status,
                    $loan->repayment_terms,
                    $loan->approvedBy->name ?? '',
                    $loan->days_overdue,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function eligibilityCheck(Request $request)
    {
        $request->validate([
            'farmer_id' => 'required|exists:farmers,id',
        ]);

        $farmer = Farmer::with('loans')->find($request->farmer_id);

        // Check farmer status
        if (!$farmer->isActive()) {
            return response()->json([
                'eligible' => false,
                'reasons' => ['Farmer is not active']
            ]);
        }

        $reasons = [];

        // Check for existing active loans
        $activeLoans = $farmer->loans()->whereIn('status', ['active', 'partial', 'overdue'])->count();
        if ($activeLoans > 0) {
            $reasons[] = "Has {$activeLoans} active loan(s)";
        }

        // Check for defaulted loans
        $defaultedLoans = $farmer->loans()->where('status', 'defaulted')->count();
        if ($defaultedLoans > 0) {
            $reasons[] = "Has {$defaultedLoans} defaulted loan(s)";
        }

        // Check payment history (if more than 2 overdue loans in the past)
        $overdueHistory = $farmer->loans()->where('status', 'overdue')->count();
        if ($overdueHistory > 2) {
            $reasons[] = "Poor repayment history ({$overdueHistory} overdue loans)";
        }

        return response()->json([
            'eligible' => empty($reasons),
            'reasons' => $reasons,
            'farmer' => [
                'name' => $farmer->full_name,
                'farmer_code' => $farmer->farmer_code,
                'total_loans' => $farmer->loans->count(),
                'active_loans' => $activeLoans,
                'total_loan_amount' => $farmer->loans->sum('amount'),
                'outstanding_balance' => $farmer->outstanding_balance,
            ]
        ]);
    }

    public function generateAgreement(Loan $loan)
    {
        $pdfService = new \App\Services\PdfService();
        $html = $pdfService->generateLoanAgreement($loan);
        
        return response($html)->header('Content-Type', 'text/html');
    }

    public function generateRepaymentReceipt(LoanRepayment $repayment)
    {
        $pdfService = new \App\Services\PdfService();
        $html = $pdfService->generateLoanReceipt($repayment);
        
        return response($html)->header('Content-Type', 'text/html');
    }

    public function markAsDefaulted(Request $request)
    {
        $request->validate([
            'loan_ids' => 'required|array',
            'loan_ids.*' => 'exists:loans,id',
            'reason' => 'required|string',
        ]);

        $updated = 0;
        foreach ($request->loan_ids as $loanId) {
            $loan = Loan::find($loanId);
            if (in_array($loan->status, ['active', 'partial', 'overdue'])) {
                $loan->update(['status' => 'defaulted']);
                $updated++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "{$updated} loan(s) marked as defaulted.",
        ]);
    }

    public function overdueReport()
    {
        $overdueLoans = Loan::with(['farmer', 'branch'])
                           ->where('status', 'overdue')
                           ->orWhere(function ($query) {
                               $query->whereIn('status', ['active', 'partial'])
                                     ->where('due_date', '<', now());
                           })
                           ->get();

        return view('loans.overdue-report', compact('overdueLoans'));
    }
}