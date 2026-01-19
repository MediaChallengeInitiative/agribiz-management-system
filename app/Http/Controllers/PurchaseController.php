<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Farmer;
use App\Models\Branch;
use App\Models\ProduceType;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    /**
     * Display a listing of purchases.
     */
    public function index(Request $request)
    {
        // Optimized query with minimal eager loading
        $query = Purchase::with(['farmer:id,farmer_code,first_name,last_name', 'branch:id,name,code', 'produceType:id,name', 'recorder:id,name'])
                         ->select('id', 'purchase_number', 'farmer_id', 'branch_id', 'produce_type_id', 'quantity', 'unit_price', 'total_amount', 'purchase_date', 'recorded_by', 'created_at');

        // Branch filtering for non-administrators
        if (auth()->user()->branch_id && !auth()->user()->hasRole('administrator')) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            
            // Search by purchase number or farmer details
            if (str_starts_with($searchTerm, 'PCH-') || is_numeric($searchTerm)) {
                $query->where('purchase_number', 'like', "%{$searchTerm}%");
            } else {
                $query->whereHas('farmer', function ($q) use ($searchTerm) {
                    $q->where('farmer_code', 'like', "%{$searchTerm}%")
                      ->orWhere('first_name', 'like', "%{$searchTerm}%")
                      ->orWhere('last_name', 'like', "%{$searchTerm}%");
                });
            }
        }

        // Branch filter
        if ($request->has('branch') && $request->branch) {
            $query->where('branch_id', $request->branch);
        }

        // Produce type filter
        if ($request->has('produce_type') && $request->produce_type) {
            $query->where('produce_type_id', $request->produce_type);
        }

        // Date filters
        if ($request->has('date_from') && $request->date_from) {
            $query->where('purchase_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->where('purchase_date', '<=', $request->date_to);
        }

        // Get paginated results
        $purchases = $query->orderBy('created_at', 'desc')
                          ->paginate(15)
                          ->withQueryString();

        // Cache branches and produce types for filters
        $branches = cache()->remember('branches_list', 1800, function() {
            return Branch::select('id', 'name')->get();
        });

        $produceTypes = cache()->remember('produce_types_list', 1800, function() {
            return ProduceType::select('id', 'name')->get();
        });

        return view('purchases.index', compact('purchases', 'branches', 'produceTypes'));
    }

    /**
     * Show the form for creating a new purchase.
     */
    public function create(Request $request)
    {
        $farmers = [];
        $selectedFarmer = null;

        // If farmer_id is provided, pre-select the farmer
        if ($request->has('farmer_id')) {
            $selectedFarmer = Farmer::find($request->farmer_id);
        }

        $branches = Branch::all();
        $produceTypes = ProduceType::all();
        
        // Get farmers for the current user's branch (if applicable)
        if (auth()->user()->branch_id && !auth()->user()->hasRole('administrator')) {
            $farmers = Farmer::where('branch_id', auth()->user()->branch_id)
                            ->select('id', 'farmer_code', 'first_name', 'last_name', 'phone')
                            ->get();
        } else {
            $farmers = Farmer::select('id', 'farmer_code', 'first_name', 'last_name', 'phone', 'branch_id')
                            ->with('branch:id,name')
                            ->get();
        }

        return view('purchases.create', compact('farmers', 'branches', 'produceTypes', 'selectedFarmer'));
    }

    /**
     * Store a newly created purchase in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'farmer_id' => 'required|exists:farmers,id',
            'branch_id' => 'required|exists:branches,id',
            'produce_type_id' => 'required|exists:produce_types,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit_price' => 'required|numeric|min:0.01',
            'purchase_date' => 'required|date',
            'receipt_number' => 'nullable|string|max:255',
            'linked_to_loan' => 'boolean',
            'loan_id' => 'nullable|exists:loans,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Add recorded_by
        $validated['recorded_by'] = Auth::id();
        
        // Calculate total amount
        $validated['total_amount'] = $validated['quantity'] * $validated['unit_price'];

        DB::beginTransaction();
        try {
            $purchase = Purchase::create($validated);

            // If linked to loan, update loan balance
            if ($validated['linked_to_loan'] && $validated['loan_id']) {
                $loan = Loan::find($validated['loan_id']);
                if ($loan && $loan->farmer_id == $validated['farmer_id']) {
                    $loan->decrement('balance', $validated['total_amount']);
                    
                    // Update loan status if fully paid
                    if ($loan->fresh()->balance <= 0) {
                        $loan->update(['status' => 'completed']);
                    }
                }
            }

            DB::commit();

            return redirect()->route('purchases.index')
                           ->with('success', 'Purchase recorded successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Failed to record purchase: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified purchase.
     */
    public function show(Purchase $purchase)
    {
        $purchase->load(['farmer', 'branch', 'produceType', 'loan', 'recorder']);
        
        return view('purchases.show', compact('purchase'));
    }

    /**
     * Show the form for editing the specified purchase.
     */
    public function edit(Purchase $purchase)
    {
        $farmers = [];
        $branches = Branch::all();
        $produceTypes = ProduceType::all();
        
        // Get farmers for the current user's branch (if applicable)
        if (auth()->user()->branch_id && !auth()->user()->hasRole('administrator')) {
            $farmers = Farmer::where('branch_id', auth()->user()->branch_id)
                            ->select('id', 'farmer_code', 'first_name', 'last_name', 'phone')
                            ->get();
        } else {
            $farmers = Farmer::select('id', 'farmer_code', 'first_name', 'last_name', 'phone', 'branch_id')
                            ->with('branch:id,name')
                            ->get();
        }

        $purchase->load(['farmer', 'branch', 'produceType', 'loan']);

        return view('purchases.edit', compact('purchase', 'farmers', 'branches', 'produceTypes'));
    }

    /**
     * Update the specified purchase in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'farmer_id' => 'required|exists:farmers,id',
            'branch_id' => 'required|exists:branches,id',
            'produce_type_id' => 'required|exists:produce_types,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit_price' => 'required|numeric|min:0.01',
            'purchase_date' => 'required|date',
            'receipt_number' => 'nullable|string|max:255',
            'linked_to_loan' => 'boolean',
            'loan_id' => 'nullable|exists:loans,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Calculate total amount
        $validated['total_amount'] = $validated['quantity'] * $validated['unit_price'];

        DB::beginTransaction();
        try {
            // Store old values for inventory adjustment
            $oldQuantity = $purchase->quantity;
            $oldProduceTypeId = $purchase->produce_type_id;
            $oldBranchId = $purchase->branch_id;

            $purchase->update($validated);

            // Adjust inventory if quantity or type changed
            if ($oldQuantity != $validated['quantity'] || 
                $oldProduceTypeId != $validated['produce_type_id'] ||
                $oldBranchId != $validated['branch_id']) {
                
                // Reduce old inventory
                $oldInventory = \App\Models\Inventory::where('branch_id', $oldBranchId)
                                                   ->where('produce_type_id', $oldProduceTypeId)
                                                   ->first();
                if ($oldInventory) {
                    $oldInventory->decrement('quantity', $oldQuantity);
                    $oldInventory->decrement('available_quantity', $oldQuantity);
                }

                // Increase new inventory
                $newInventory = \App\Models\Inventory::firstOrCreate(
                    [
                        'branch_id' => $validated['branch_id'],
                        'produce_type_id' => $validated['produce_type_id'],
                    ],
                    [
                        'quantity' => 0,
                        'available_quantity' => 0,
                        'reserved_quantity' => 0,
                        'minimum_stock' => 0,
                    ]
                );
                
                $newInventory->increment('quantity', $validated['quantity']);
                $newInventory->increment('available_quantity', $validated['quantity']);
            }

            DB::commit();

            return redirect()->route('purchases.index')
                           ->with('success', 'Purchase updated successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Failed to update purchase: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified purchase from storage.
     */
    public function destroy(Purchase $purchase)
    {
        DB::beginTransaction();
        try {
            // Adjust inventory
            $inventory = \App\Models\Inventory::where('branch_id', $purchase->branch_id)
                                            ->where('produce_type_id', $purchase->produce_type_id)
                                            ->first();
            if ($inventory) {
                $inventory->decrement('quantity', $purchase->quantity);
                $inventory->decrement('available_quantity', $purchase->quantity);
            }

            // If linked to loan, add back to loan balance
            if ($purchase->linked_to_loan && $purchase->loan_id) {
                $loan = Loan::find($purchase->loan_id);
                if ($loan) {
                    $loan->increment('balance', $purchase->total_amount);
                    $loan->update(['status' => 'active']); // Reactivate if it was completed
                }
            }

            $purchase->delete();

            DB::commit();

            return redirect()->route('purchases.index')
                           ->with('success', 'Purchase deleted successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Failed to delete purchase: ' . $e->getMessage());
        }
    }

    /**
     * Get farmers for a specific branch (AJAX)
     */
    public function getFarmersForBranch(Request $request)
    {
        $branchId = $request->get('branch_id');
        
        $farmers = Farmer::where('branch_id', $branchId)
                        ->select('id', 'farmer_code', 'first_name', 'last_name', 'phone')
                        ->get()
                        ->map(function ($farmer) {
                            return [
                                'id' => $farmer->id,
                                'text' => "{$farmer->farmer_code} - {$farmer->first_name} {$farmer->last_name}",
                                'phone' => $farmer->phone
                            ];
                        });

        return response()->json($farmers);
    }

    /**
     * Get loans for a specific farmer (AJAX)
     */
    public function getLoansForFarmer(Request $request)
    {
        $farmerId = $request->get('farmer_id');
        
        $loans = Loan::where('farmer_id', $farmerId)
                    ->where('status', 'active')
                    ->where('balance', '>', 0)
                    ->select('id', 'loan_number', 'amount', 'balance')
                    ->get()
                    ->map(function ($loan) {
                        return [
                            'id' => $loan->id,
                            'text' => "{$loan->loan_number} - Balance: UGX " . number_format($loan->balance),
                            'balance' => $loan->balance
                        ];
                    });

        return response()->json($loans);
    }
}