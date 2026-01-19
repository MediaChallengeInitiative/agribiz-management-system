<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_number',
        'farmer_id',
        'branch_id',
        'produce_type_id',
        'quantity',
        'unit_price',
        'total_amount',
        'purchase_date',
        'receipt_number',
        'status',
        'linked_to_loan',
        'loan_id',
        'notes',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'linked_to_loan' => 'boolean',
            'status' => 'string',
        ];
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function produceType(): BelongsTo
    {
        return $this->belongsTo(ProduceType::class);
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($purchase) {
            if (empty($purchase->purchase_number)) {
                $purchase->purchase_number = self::generatePurchaseNumber($purchase->branch_id);
            }
            
            // Calculate total amount
            $purchase->total_amount = $purchase->quantity * $purchase->unit_price;
        });

        static::created(function ($purchase) {
            // Update inventory
            $inventory = Inventory::firstOrCreate(
                [
                    'branch_id' => $purchase->branch_id,
                    'produce_type_id' => $purchase->produce_type_id,
                ],
                [
                    'quantity' => 0,
                    'available_quantity' => 0,
                    'reserved_quantity' => 0,
                    'minimum_stock' => 0,
                ]
            );
            
            $inventory->increment('quantity', $purchase->quantity);
            $inventory->increment('available_quantity', $purchase->quantity);
        });
    }

    public static function generatePurchaseNumber($branchId): string
    {
        $branch = Branch::find($branchId);
        $year = date('Y');
        $month = date('m');
        
        $lastPurchase = self::where('branch_id', $branchId)
                           ->whereYear('created_at', $year)
                           ->whereMonth('created_at', $month)
                           ->latest('id')
                           ->first();
        
        $nextNumber = $lastPurchase ? (int)substr($lastPurchase->purchase_number, -4) + 1 : 1;
        
        return $branch->code . '-PCH-' . $year . $month . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('purchase_date', [$startDate, $endDate]);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}