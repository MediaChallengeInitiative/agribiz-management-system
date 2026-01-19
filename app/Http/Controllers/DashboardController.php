<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Farmer;
use App\Models\Loan;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Employee;
use App\Models\Inventory;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $branchId = $user->branch_id;
        
        // Get date range for filtering (default to current month)
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        
        // Base statistics
        $stats = $this->getStatistics($branchId, $startDate, $endDate);
        
        // Recent activities
        $recentActivities = $this->getRecentActivities($branchId);
        
        // Charts data
        $chartsData = $this->getChartsData($branchId, $startDate, $endDate);
        
        // Alerts and notifications
        $alerts = $this->getAlerts($branchId);
        
        return view('dashboard', compact(
            'stats',
            'recentActivities', 
            'chartsData',
            'alerts',
            'startDate',
            'endDate'
        ));
    }
    
    private function getStatistics($branchId, $startDate, $endDate)
    {
        // Cache statistics for 5 minutes to reduce database load
        $cacheKey = "dashboard_stats_{$branchId}_{$startDate}_{$endDate}";
        
        return cache()->remember($cacheKey, 300, function() use ($branchId, $startDate, $endDate) {
            // Single optimized query for all farmer stats
            $farmerStats = Farmer::selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active,
                SUM(CASE WHEN DATE(registration_date) >= ? THEN 1 ELSE 0 END) as this_month
            ', [now()->startOfMonth()])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->first();

            // Single optimized query for all loan stats
            $loanStats = Loan::selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status IN ("active", "partial") THEN 1 ELSE 0 END) as active,
                SUM(CASE WHEN status = "overdue" THEN 1 ELSE 0 END) as overdue,
                SUM(amount) as total_amount,
                SUM(CASE WHEN status IN ("active", "partial", "overdue") THEN balance ELSE 0 END) as outstanding
            ')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->first();

            // Single query for produce stats
            $produceStats = \DB::table('purchases')
                ->selectRaw('
                    SUM(CASE WHEN purchase_date BETWEEN ? AND ? THEN total_amount ELSE 0 END) as total_purchases,
                    COUNT(CASE WHEN purchase_date BETWEEN ? AND ? THEN 1 END) as purchase_count
                ', [$startDate, $endDate, $startDate, $endDate])
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->first();

            $salesStats = \DB::table('sales')
                ->selectRaw('
                    SUM(CASE WHEN sale_date BETWEEN ? AND ? THEN total_amount ELSE 0 END) as total_sales,
                    COUNT(CASE WHEN sale_date BETWEEN ? AND ? THEN 1 END) as sales_count
                ', [$startDate, $endDate, $startDate, $endDate])
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->first();

            // Employee stats
            $employeeStats = Employee::selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active
            ')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->first();

            return [
                'farmers' => [
                    'total' => $farmerStats->total ?? 0,
                    'active' => $farmerStats->active ?? 0,
                    'this_month' => $farmerStats->this_month ?? 0,
                    'growth' => $this->getGrowthPercentage(Farmer::class, $branchId),
                ],
                'loans' => [
                    'total' => $loanStats->total ?? 0,
                    'active' => $loanStats->active ?? 0,
                    'overdue' => $loanStats->overdue ?? 0,
                    'total_amount' => $loanStats->total_amount ?? 0,
                    'outstanding' => $loanStats->outstanding ?? 0,
                ],
                'produce' => [
                    'total_purchases' => $produceStats->total_purchases ?? 0,
                    'total_sales' => $salesStats->total_sales ?? 0,
                    'revenue' => ($salesStats->total_sales ?? 0) - ($produceStats->total_purchases ?? 0),
                    'transactions_count' => ($produceStats->purchase_count ?? 0) + ($salesStats->sales_count ?? 0),
                ],
                'employees' => [
                    'total' => $employeeStats->total ?? 0,
                    'active' => $employeeStats->active ?? 0,
                ],
            ];
        });
    }
    
    private function getRecentActivities($branchId, $limit = 10)
    {
        // Cache recent activities for 2 minutes
        $cacheKey = "recent_activities_{$branchId}";
        
        return cache()->remember($cacheKey, 120, function() use ($branchId, $limit) {
            $activities = [];
            
            // Optimized farmer registrations with minimal fields
            $farmers = Farmer::select('id', 'first_name', 'last_name', 'created_at')
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->latest()
                ->limit(3)
                ->get();
                
            foreach ($farmers as $farmer) {
                $activities[] = [
                    'type' => 'farmer_registered',
                    'icon' => 'user-plus',
                    'title' => "New farmer registered: {$farmer->first_name} {$farmer->last_name}",
                    'time' => $farmer->created_at,
                    'link' => route('farmers.show', $farmer),
                ];
            }
            
            // Optimized loans with eager loading and minimal fields
            $loans = Loan::with(['farmer:id,first_name,last_name'])
                ->select('id', 'farmer_id', 'amount', 'created_at')
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->latest()
                ->limit(3)
                ->get();
                
            foreach ($loans as $loan) {
                $activities[] = [
                    'type' => 'loan_issued',
                    'icon' => 'banknotes',
                    'title' => "Loan issued to {$loan->farmer->first_name} {$loan->farmer->last_name} - KSH " . number_format($loan->amount),
                    'time' => $loan->created_at,
                    'link' => route('loans.show', $loan),
                ];
            }
            
            // Sort by time and limit
            usort($activities, fn($a, $b) => $b['time'] <=> $a['time']);
            return array_slice($activities, 0, $limit);
        });
    }
    
    private function getChartsData($branchId, $startDate, $endDate)
    {
        return [
            'loan_status' => $this->getLoanStatusChart($branchId),
            'monthly_revenue' => $this->getMonthlyRevenueChart($branchId),
            'farmer_registrations' => $this->getFarmerRegistrationChart($branchId),
        ];
    }
    
    private function getLoanStatusChart($branchId)
    {
        $loans = Loan::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();
            
        return [
            'labels' => $loans->pluck('status')->map('ucfirst')->toArray(),
            'data' => $loans->pluck('count')->toArray(),
            'colors' => ['#10B981', '#F59E0B', '#EF4444', '#6B7280', '#8B5CF6'],
        ];
    }
    
    private function getMonthlyRevenueChart($branchId)
    {
        $months = collect(range(1, 12))->map(function ($month) use ($branchId) {
            $revenue = Sale::when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->whereMonth('sale_date', $month)
                ->whereYear('sale_date', date('Y'))
                ->sum('total_amount');
                
            return [
                'month' => date('M', mktime(0, 0, 0, $month, 1)),
                'revenue' => $revenue,
            ];
        });
        
        return [
            'labels' => $months->pluck('month')->toArray(),
            'data' => $months->pluck('revenue')->toArray(),
        ];
    }
    
    private function getFarmerRegistrationChart($branchId)
    {
        $months = collect(range(1, 6))->map(function ($monthsAgo) use ($branchId) {
            $date = now()->subMonths($monthsAgo);
            $count = Farmer::when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->whereMonth('registration_date', $date->month)
                ->whereYear('registration_date', $date->year)
                ->count();
                
            return [
                'month' => $date->format('M'),
                'count' => $count,
            ];
        })->reverse();
        
        return [
            'labels' => $months->pluck('month')->toArray(),
            'data' => $months->pluck('count')->toArray(),
        ];
    }
    
    private function getAlerts($branchId)
    {
        $alerts = [];
        
        // Overdue loans
        $overdueCount = Loan::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('status', 'overdue')
            ->count();
            
        if ($overdueCount > 0) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'Overdue Loans',
                'message' => "{$overdueCount} loans are overdue",
                'link' => route('loans.index', ['status' => 'overdue']),
            ];
        }
        
        // Low stock items
        $lowStockCount = Inventory::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->whereRaw('available_quantity <= minimum_stock')
            ->count();
            
        if ($lowStockCount > 0) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'Low Stock',
                'message' => "{$lowStockCount} items are running low",
                'link' => route('inventory.index', ['low_stock' => true]),
            ];
        }
        
        return $alerts;
    }
    
    private function getGrowthPercentage($model, $branchId)
    {
        $currentMonth = $model::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
            
        $lastMonth = $model::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
            
        return $lastMonth > 0 ? round((($currentMonth - $lastMonth) / $lastMonth) * 100, 1) : 0;
    }
}