<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Farmer;
use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Employee;
use App\Models\SalaryPayment;
use App\Models\Inventory;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function financialSummary(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        $branchId = $request->get('branch_id');

        $branches = Branch::all();

        // Loan disbursements
        $loanDisbursements = Loan::query()
            ->whereBetween('issue_date', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->sum('amount');

        // Loan repayments received
        $loanRepayments = LoanRepayment::query()
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->whereHas('loan', fn($lq) => $lq->where('branch_id', $branchId)))
            ->sum('amount');

        // Purchase expenses
        $purchaseExpenses = Purchase::query()
            ->whereBetween('purchase_date', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->sum('total_amount');

        // Sale revenues
        $saleRevenues = Sale::query()
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->sum('total_amount');

        // Salary expenses
        $salaryExpenses = SalaryPayment::query()
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->whereHas('employee', fn($eq) => $eq->where('branch_id', $branchId)))
            ->sum('amount');

        // Outstanding loans
        $outstandingLoans = Loan::query()
            ->whereIn('status', ['active', 'partial', 'overdue'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->sum('balance');

        // Net cash flow
        $totalInflow = $loanRepayments + $saleRevenues;
        $totalOutflow = $loanDisbursements + $purchaseExpenses + $salaryExpenses;
        $netCashFlow = $totalInflow - $totalOutflow;

        // Monthly trends (last 12 months)
        $monthlyData = collect(range(0, 11))->map(function ($i) use ($branchId) {
            $date = now()->subMonths($i);
            $startOfMonth = $date->copy()->startOfMonth();
            $endOfMonth = $date->copy()->endOfMonth();

            $disbursements = Loan::whereBetween('issue_date', [$startOfMonth, $endOfMonth])
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->sum('amount');

            $repayments = LoanRepayment::whereBetween('payment_date', [$startOfMonth, $endOfMonth])
                ->when($branchId, fn($q) => $q->whereHas('loan', fn($lq) => $lq->where('branch_id', $branchId)))
                ->sum('amount');

            $sales = Sale::whereBetween('sale_date', [$startOfMonth, $endOfMonth])
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->sum('total_amount');

            return [
                'month' => $date->format('M Y'),
                'disbursements' => $disbursements,
                'repayments' => $repayments,
                'sales' => $sales,
            ];
        })->reverse()->values();

        return view('reports.financial-summary', compact(
            'branches', 'startDate', 'endDate', 'branchId',
            'loanDisbursements', 'loanRepayments', 'purchaseExpenses', 
            'saleRevenues', 'salaryExpenses', 'outstandingLoans',
            'totalInflow', 'totalOutflow', 'netCashFlow', 'monthlyData'
        ));
    }

    public function loanPortfolio(Request $request)
    {
        $branchId = $request->get('branch_id');
        $branches = Branch::all();

        // Portfolio statistics
        $totalLoans = Loan::when($branchId, fn($q) => $q->where('branch_id', $branchId))->count();
        $totalAmount = Loan::when($branchId, fn($q) => $q->where('branch_id', $branchId))->sum('amount');
        $outstandingAmount = Loan::whereIn('status', ['active', 'partial', 'overdue'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->sum('balance');

        $activeLoans = Loan::where('status', 'active')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();

        $overdueLoans = Loan::where('status', 'overdue')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();

        $defaultedLoans = Loan::where('status', 'defaulted')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();

        // Portfolio quality metrics
        $portfolioAtRisk = $overdueLoans + $defaultedLoans;
        $portfolioAtRiskRate = $totalLoans > 0 ? ($portfolioAtRisk / $totalLoans) * 100 : 0;

        // Loan distribution by type
        $loanTypes = Loan::select('type', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total_amount'))
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->groupBy('type')
            ->get();

        // Age analysis
        $ageAnalysis = Loan::select(
                DB::raw('CASE 
                    WHEN DATEDIFF(NOW(), issue_date) <= 30 THEN "0-30 days"
                    WHEN DATEDIFF(NOW(), issue_date) <= 90 THEN "31-90 days"
                    WHEN DATEDIFF(NOW(), issue_date) <= 180 THEN "91-180 days"
                    WHEN DATEDIFF(NOW(), issue_date) <= 365 THEN "181-365 days"
                    ELSE "Over 1 year"
                END as age_bracket'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(balance) as outstanding_amount')
            )
            ->whereIn('status', ['active', 'partial', 'overdue'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->groupBy('age_bracket')
            ->get();

        // Top borrowers
        $topBorrowers = Farmer::with(['loans', 'branch'])
            ->select('farmers.*')
            ->join('loans', 'farmers.id', '=', 'loans.farmer_id')
            ->when($branchId, fn($q) => $q->where('farmers.branch_id', $branchId))
            ->groupBy('farmers.id')
            ->orderByRaw('SUM(loans.amount) DESC')
            ->take(10)
            ->get()
            ->map(function ($farmer) {
                return [
                    'farmer' => $farmer,
                    'total_borrowed' => $farmer->loans->sum('amount'),
                    'outstanding_balance' => $farmer->loans->whereIn('status', ['active', 'partial', 'overdue'])->sum('balance'),
                    'loan_count' => $farmer->loans->count(),
                ];
            });

        return view('reports.loan-portfolio', compact(
            'branches', 'branchId', 'totalLoans', 'totalAmount', 'outstandingAmount',
            'activeLoans', 'overdueLoans', 'defaultedLoans', 'portfolioAtRisk', 'portfolioAtRiskRate',
            'loanTypes', 'ageAnalysis', 'topBorrowers'
        ));
    }

    public function farmersAnalysis(Request $request)
    {
        $branchId = $request->get('branch_id');
        $branches = Branch::all();

        // Farmer statistics
        $totalFarmers = Farmer::when($branchId, fn($q) => $q->where('branch_id', $branchId))->count();
        $activeFarmers = Farmer::where('status', 'active')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();

        // Farmers with loans
        $farmersWithLoans = Farmer::whereHas('loans')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();

        // Farmers by branch
        $farmersByBranch = Farmer::with('branch')
            ->select('branch_id', DB::raw('COUNT(*) as count'))
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->groupBy('branch_id')
            ->get();

        // Registration trends (last 12 months)
        $registrationTrends = collect(range(0, 11))->map(function ($i) use ($branchId) {
            $date = now()->subMonths($i);
            $count = Farmer::whereMonth('registration_date', $date->month)
                ->whereYear('registration_date', $date->year)
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->count();

            return [
                'month' => $date->format('M Y'),
                'count' => $count,
            ];
        })->reverse()->values();

        // Most active farmers (by transaction volume)
        $mostActiveFarmers = Farmer::with(['loans', 'purchases', 'branch'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get()
            ->map(function ($farmer) {
                $totalTransactions = $farmer->loans->count() + $farmer->purchases->count();
                return [
                    'farmer' => $farmer,
                    'total_transactions' => $totalTransactions,
                    'total_loan_amount' => $farmer->loans->sum('amount'),
                    'total_purchases' => $farmer->purchases->sum('total_amount'),
                ];
            })
            ->sortByDesc('total_transactions')
            ->take(10);

        return view('reports.farmers-analysis', compact(
            'branches', 'branchId', 'totalFarmers', 'activeFarmers', 
            'farmersWithLoans', 'farmersByBranch', 'registrationTrends', 'mostActiveFarmers'
        ));
    }

    public function inventoryReport(Request $request)
    {
        $branchId = $request->get('branch_id');
        $branches = Branch::all();

        // Inventory summary
        $totalItems = Inventory::when($branchId, fn($q) => $q->where('branch_id', $branchId))->count();
        $lowStockItems = Inventory::lowStock()
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();
        $outOfStockItems = Inventory::outOfStock()
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();

        // Total inventory value
        $totalValue = Inventory::with('produceType')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get()
            ->sum(function ($inventory) {
                return $inventory->quantity * ($inventory->produceType->current_price ?? 0);
            });

        // Inventory by produce type
        $inventoryByType = Inventory::with(['produceType', 'branch'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get()
            ->groupBy('produce_type_id')
            ->map(function ($items) {
                $first = $items->first();
                return [
                    'produce_type' => $first->produceType->name,
                    'total_quantity' => $items->sum('quantity'),
                    'total_available' => $items->sum('available_quantity'),
                    'total_reserved' => $items->sum('reserved_quantity'),
                    'branches' => $items->count(),
                    'low_stock_branches' => $items->where('stock_status', 'low_stock')->count(),
                    'out_of_stock_branches' => $items->where('stock_status', 'out_of_stock')->count(),
                ];
            });

        // Critical stock alerts
        $criticalAlerts = Inventory::with(['produceType', 'branch'])
            ->where(function ($query) {
                $query->lowStock()->orWhere->outOfStock();
            })
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->orderBy('available_quantity', 'asc')
            ->get();

        return view('reports.inventory', compact(
            'branches', 'branchId', 'totalItems', 'lowStockItems', 'outOfStockItems',
            'totalValue', 'inventoryByType', 'criticalAlerts'
        ));
    }

    public function salesReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        $branchId = $request->get('branch_id');

        $branches = Branch::all();

        // Sales summary
        $totalSales = Sale::whereBetween('sale_date', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();

        $totalRevenue = Sale::whereBetween('sale_date', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->sum('total_amount');

        $averageSaleValue = $totalSales > 0 ? $totalRevenue / $totalSales : 0;

        // Sales by produce type
        $salesByType = Sale::with('produceType')
            ->select('produce_type_id', 
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(total_amount) as total_amount'),
                DB::raw('COUNT(*) as sale_count'))
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->groupBy('produce_type_id')
            ->orderBy('total_amount', 'desc')
            ->get();

        // Daily sales trends
        $dailySales = Sale::select(
                DB::raw('DATE(sale_date) as sale_day'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(total_amount) as revenue'))
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->groupBy('sale_day')
            ->orderBy('sale_day')
            ->get();

        // Top customers (by volume)
        $topCustomers = Sale::select('buyer_name',
                DB::raw('COUNT(*) as purchase_count'),
                DB::raw('SUM(total_amount) as total_spent'))
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->groupBy('buyer_name')
            ->orderBy('total_spent', 'desc')
            ->take(10)
            ->get();

        return view('reports.sales', compact(
            'branches', 'branchId', 'startDate', 'endDate',
            'totalSales', 'totalRevenue', 'averageSaleValue',
            'salesByType', 'dailySales', 'topCustomers'
        ));
    }

    public function employeeReport(Request $request)
    {
        $branchId = $request->get('branch_id');
        $branches = Branch::all();

        // Employee statistics
        $totalEmployees = Employee::when($branchId, fn($q) => $q->where('branch_id', $branchId))->count();
        $activeEmployees = Employee::where('status', 'active')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();
        $terminatedEmployees = Employee::where('status', 'terminated')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();

        // Salary expenses (current month)
        $currentMonthSalaries = SalaryPayment::where('month', now()->month)
            ->where('year', now()->year)
            ->when($branchId, fn($q) => $q->whereHas('employee', fn($eq) => $eq->where('branch_id', $branchId)))
            ->sum('amount');

        // Employees by department
        $employeesByDepartment = Employee::select('department', DB::raw('COUNT(*) as count'))
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->groupBy('department')
            ->get();

        // Employees by position
        $employeesByPosition = Employee::select('position', DB::raw('COUNT(*) as count'))
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->groupBy('position')
            ->orderBy('count', 'desc')
            ->get();

        // Salary distribution
        $salaryDistribution = Employee::select(
                DB::raw('CASE 
                    WHEN base_salary <= 50000 THEN "Under 50K"
                    WHEN base_salary <= 100000 THEN "50K-100K"
                    WHEN base_salary <= 200000 THEN "100K-200K"
                    WHEN base_salary <= 500000 THEN "200K-500K"
                    ELSE "Above 500K"
                END as salary_range'),
                DB::raw('COUNT(*) as count'))
            ->where('status', 'active')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->groupBy('salary_range')
            ->get();

        return view('reports.employee', compact(
            'branches', 'branchId', 'totalEmployees', 'activeEmployees', 'terminatedEmployees',
            'currentMonthSalaries', 'employeesByDepartment', 'employeesByPosition', 'salaryDistribution'
        ));
    }

    public function exportReport(Request $request)
    {
        $reportType = $request->get('type');
        $format = $request->get('format', 'csv'); // csv, pdf

        switch ($reportType) {
            case 'financial_summary':
                return $this->exportFinancialSummary($request, $format);
            case 'loan_portfolio':
                return $this->exportLoanPortfolio($request, $format);
            case 'farmers_analysis':
                return $this->exportFarmersAnalysis($request, $format);
            case 'inventory':
                return $this->exportInventoryReport($request, $format);
            case 'sales':
                return $this->exportSalesReport($request, $format);
            case 'employee':
                return $this->exportEmployeeReport($request, $format);
            default:
                return redirect()->back()->with('error', 'Invalid report type');
        }
    }

    private function exportFinancialSummary($request, $format)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        $branchId = $request->get('branch_id');

        // Get financial data
        $data = [
            'loan_disbursements' => Loan::whereBetween('issue_date', [$startDate, $endDate])
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->sum('amount'),
            'loan_repayments' => LoanRepayment::whereBetween('payment_date', [$startDate, $endDate])
                ->when($branchId, fn($q) => $q->whereHas('loan', fn($lq) => $lq->where('branch_id', $branchId)))
                ->sum('amount'),
            'purchase_expenses' => Purchase::whereBetween('purchase_date', [$startDate, $endDate])
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->sum('total_amount'),
            'sale_revenues' => Sale::whereBetween('sale_date', [$startDate, $endDate])
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->sum('total_amount'),
            'salary_expenses' => SalaryPayment::whereBetween('payment_date', [$startDate, $endDate])
                ->when($branchId, fn($q) => $q->whereHas('employee', fn($eq) => $eq->where('branch_id', $branchId)))
                ->sum('amount'),
            'outstanding_loans' => Loan::whereIn('status', ['active', 'partial', 'overdue'])
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->sum('balance'),
        ];

        $data['total_inflow'] = $data['loan_repayments'] + $data['sale_revenues'];
        $data['total_outflow'] = $data['loan_disbursements'] + $data['purchase_expenses'] + $data['salary_expenses'];
        $data['net_cash_flow'] = $data['total_inflow'] - $data['total_outflow'];

        if ($format === 'pdf') {
            $pdfService = new \App\Services\PdfService();
            $period = "$startDate to $endDate";
            $html = $pdfService->generateFinancialReport($data, $period);
            return response($html)->header('Content-Type', 'text/html');
        }

        // CSV format
        $filename = 'financial_summary_' . now()->format('Y_m_d_H_i_s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($data, $startDate, $endDate) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Financial Summary Report']);
            fputcsv($file, ['Period', "$startDate to $endDate"]);
            fputcsv($file, []);
            
            fputcsv($file, ['Category', 'Amount']);
            fputcsv($file, ['Loan Disbursements', $data['loan_disbursements']]);
            fputcsv($file, ['Loan Repayments', $data['loan_repayments']]);
            fputcsv($file, ['Purchase Expenses', $data['purchase_expenses']]);
            fputcsv($file, ['Sale Revenues', $data['sale_revenues']]);
            fputcsv($file, ['Salary Expenses', $data['salary_expenses']]);
            fputcsv($file, []);
            fputcsv($file, ['Total Inflow', $data['total_inflow']]);
            fputcsv($file, ['Total Outflow', $data['total_outflow']]);
            fputcsv($file, ['Net Cash Flow', $data['net_cash_flow']]);
            fputcsv($file, ['Outstanding Loans', $data['outstanding_loans']]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportLoanPortfolio($request, $format)
    {
        $branchId = $request->get('branch_id');
        
        $loans = Loan::with(['farmer', 'branch'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get();

        $filename = 'loan_portfolio_' . now()->format('Y_m_d_H_i_s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($loans) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, [
                'Loan Number', 'Farmer', 'Branch', 'Amount', 'Balance', 
                'Issue Date', 'Due Date', 'Status', 'Type', 'Days Outstanding'
            ]);

            foreach ($loans as $loan) {
                fputcsv($file, [
                    $loan->loan_number,
                    $loan->farmer->full_name,
                    $loan->branch->name,
                    $loan->amount,
                    $loan->balance,
                    $loan->issue_date->format('Y-m-d'),
                    $loan->due_date->format('Y-m-d'),
                    $loan->status,
                    $loan->type,
                    $loan->days_overdue,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function dashboardData()
    {
        // Quick stats for dashboard widgets
        $totalLoans = Loan::count();
        $activeLoans = Loan::whereIn('status', ['active', 'partial'])->count();
        $overdueLoans = Loan::where('status', 'overdue')->count();
        $totalFarmers = Farmer::where('status', 'active')->count();

        $outstandingAmount = Loan::whereIn('status', ['active', 'partial', 'overdue'])->sum('balance');
        $monthlyDisbursements = Loan::whereMonth('issue_date', now()->month)
                                   ->whereYear('issue_date', now()->year)
                                   ->sum('amount');
        
        $monthlyRepayments = LoanRepayment::whereMonth('payment_date', now()->month)
                                         ->whereYear('payment_date', now()->year)
                                         ->sum('amount');

        return response()->json([
            'total_loans' => $totalLoans,
            'active_loans' => $activeLoans,
            'overdue_loans' => $overdueLoans,
            'total_farmers' => $totalFarmers,
            'outstanding_amount' => $outstandingAmount,
            'monthly_disbursements' => $monthlyDisbursements,
            'monthly_repayments' => $monthlyRepayments,
        ]);
    }
}
