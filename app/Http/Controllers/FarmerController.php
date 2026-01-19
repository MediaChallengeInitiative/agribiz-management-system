<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Farmer;
use App\Models\Branch;
use App\Models\Loan;
use App\Models\Purchase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class FarmerController extends Controller
{
    public function index(Request $request)
    {
        // Optimized query with minimal eager loading
        $query = Farmer::with(['branch:id,name', 'loans:id,farmer_id,amount,balance,status'])
                      ->select('id', 'farmer_code', 'first_name', 'last_name', 'national_id', 'phone', 'location', 'branch_id', 'status', 'registration_date');

        // Branch filtering for non-administrators
        if (auth()->user()->branch_id && !auth()->user()->hasRole('administrator')) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        // Search functionality with indexed fields first
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('farmer_code', 'like', "%{$searchTerm}%")  // Indexed field first
                  ->orWhere('national_id', 'like', "%{$searchTerm}%")  // Indexed field
                  ->orWhere('first_name', 'like', "%{$searchTerm}%")
                  ->orWhere('last_name', 'like', "%{$searchTerm}%")
                  ->orWhere('phone', 'like', "%{$searchTerm}%")
                  ->orWhere('location', 'like', "%{$searchTerm}%");
            });
        }

        // Status filter (uses index)
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Branch filter (uses index)
        if ($request->has('branch') && $request->branch) {
            $query->where('branch_id', $request->branch);
        }

        // Optimize ordering to use index
        $farmers = $query->orderBy('created_at', 'desc')
                        ->paginate(15)
                        ->withQueryString();

        // Cache branch list for 30 minutes
        $branches = cache()->remember('branches_list', 1800, function() {
            return Branch::select('id', 'name')->get();
        });
        
        return view('farmers.index', compact('farmers', 'branches'));
    }

    public function create()
    {
        $branches = Branch::all();
        
        return view('farmers.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'national_id' => 'required|string|unique:farmers,national_id|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string',
            'location' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        $data['registration_date'] = now()->toDateString();

        // Generate farmer code
        $branch = Branch::find($request->branch_id);
        $data['farmer_code'] = $branch->generateFarmerCode();

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('farmers/photos', 'public');
            $data['photo_path'] = $photoPath;
        }

        $farmer = Farmer::create($data);

        return redirect()->route('farmers.show', $farmer)
                        ->with('success', 'Farmer registered successfully.');
    }

    public function show(Farmer $farmer)
    {
        $farmer->load(['branch', 'loans.repayments', 'purchases.produceType']);

        // Calculate statistics
        $totalLoans = $farmer->loans->sum('amount');
        $outstandingBalance = $farmer->loans()->whereIn('status', ['active', 'partial', 'overdue'])->sum('balance');
        $totalPurchases = $farmer->purchases->sum('total_amount');
        $activeLoans = $farmer->loans()->whereIn('status', ['active', 'partial', 'overdue'])->count();

        // Recent transactions
        $recentLoans = $farmer->loans()->latest()->take(5)->get();
        $recentPurchases = $farmer->purchases()->latest()->take(5)->get();

        return view('farmers.show', compact(
            'farmer', 
            'totalLoans', 
            'outstandingBalance', 
            'totalPurchases', 
            'activeLoans',
            'recentLoans',
            'recentPurchases'
        ));
    }

    public function edit(Farmer $farmer)
    {
        $branches = Branch::all();
        
        return view('farmers.edit', compact('farmer', 'branches'));
    }

    public function update(Request $request, Farmer $farmer)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'national_id' => 'required|string|max:255|unique:farmers,national_id,' . $farmer->id,
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string',
            'location' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'status' => 'required|in:active,inactive',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('photo');

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($farmer->photo_path) {
                Storage::disk('public')->delete($farmer->photo_path);
            }
            
            $photoPath = $request->file('photo')->store('farmers/photos', 'public');
            $data['photo_path'] = $photoPath;
        }

        $farmer->update($data);

        return redirect()->route('farmers.show', $farmer)
                        ->with('success', 'Farmer updated successfully.');
    }

    public function destroy(Farmer $farmer)
    {
        // Check if farmer has active loans
        if ($farmer->loans()->whereIn('status', ['active', 'partial', 'overdue'])->exists()) {
            return redirect()->back()
                            ->with('error', 'Cannot delete farmer with active loans.');
        }

        // Delete photo if exists
        if ($farmer->photo_path) {
            Storage::disk('public')->delete($farmer->photo_path);
        }

        $farmer->delete();

        return redirect()->route('farmers.index')
                        ->with('success', 'Farmer deleted successfully.');
    }

    public function ajaxSearch(Request $request)
    {
        $term = $request->get('term', '');
        
        $farmers = Farmer::where(function ($query) use ($term) {
            $query->where('farmer_code', 'like', "%{$term}%")
                  ->orWhere('first_name', 'like', "%{$term}%")
                  ->orWhere('last_name', 'like', "%{$term}%")
                  ->orWhere('national_id', 'like', "%{$term}%")
                  ->orWhere('phone', 'like', "%{$term}%");
        })
        ->where('status', 'active')
        ->limit(10)
        ->get();

        return response()->json($farmers->map(function ($farmer) {
            return [
                'id' => $farmer->id,
                'farmer_code' => $farmer->farmer_code,
                'name' => $farmer->full_name,
                'national_id' => $farmer->national_id,
                'phone' => $farmer->phone,
                'branch' => $farmer->branch->name,
                'has_active_loans' => $farmer->hasActiveLoans(),
            ];
        }));
    }

    public function export(Request $request)
    {
        $farmers = Farmer::with(['branch', 'loans'])
                         ->when($request->branch, function ($query, $branch) {
                             return $query->where('branch_id', $branch);
                         })
                         ->when($request->status, function ($query, $status) {
                             return $query->where('status', $status);
                         })
                         ->get();

        $format = $request->get('format', 'csv');

        if ($format === 'excel') {
            $excelService = new \App\Services\ExcelService();
            $content = $excelService->generateFarmersExcel($farmers);
            $filename = 'farmers_export_' . now()->format('Y_m_d_H_i_s') . '.xls';
            return $excelService->downloadExcel($content, $filename);
        }

        // Create CSV export
        $filename = 'farmers_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($farmers) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'Farmer Code',
                'First Name',
                'Last Name',
                'National ID',
                'Phone',
                'Email',
                'Location',
                'Branch',
                'Status',
                'Registration Date',
                'Total Loans',
                'Outstanding Balance'
            ]);

            // Data
            foreach ($farmers as $farmer) {
                fputcsv($file, [
                    $farmer->farmer_code,
                    $farmer->first_name,
                    $farmer->last_name,
                    $farmer->national_id,
                    $farmer->phone,
                    $farmer->email,
                    $farmer->location,
                    $farmer->branch->name,
                    $farmer->status,
                    $farmer->registration_date->format('Y-m-d'),
                    $farmer->total_loans,
                    $farmer->outstanding_balance,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function crossBranchVerification(Request $request)
    {
        $request->validate([
            'national_id' => 'required|string',
        ]);

        // Check if farmer exists in other branches
        $existingFarmer = Farmer::where('national_id', $request->national_id)->first();

        if ($existingFarmer) {
            return response()->json([
                'exists' => true,
                'farmer' => [
                    'farmer_code' => $existingFarmer->farmer_code,
                    'name' => $existingFarmer->full_name,
                    'branch' => $existingFarmer->branch->name,
                    'status' => $existingFarmer->status,
                    'registration_date' => $existingFarmer->registration_date->format('Y-m-d'),
                ]
            ]);
        }

        return response()->json(['exists' => false]);
    }
}