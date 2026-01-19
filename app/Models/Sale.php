<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_number',
        'branch_id',
        'produce_type_id',
        'quantity',
        'unit_price',
        'total_amount',
        'customer_name',
        'customer_phone',
        'sale_date',
        'invoice_number',
        'notes',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'sale_date' => 'date',
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function produceType(): BelongsTo
    {
        return $this->belongsTo(ProduceType::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($sale) {
            if (empty($sale->sale_number)) {
                $sale->sale_number = self::generateSaleNumber($sale->branch_id);
            }
            
            if (empty($sale->invoice_number)) {
                $sale->invoice_number = self::generateInvoiceNumber();
            }
            
            // Calculate total amount
            $sale->total_amount = $sale->quantity * $sale->unit_price;
        });

        static::created(function ($sale) {
            // Update inventory
            $inventory = Inventory::where('branch_id', $sale->branch_id)
                                 ->where('produce_type_id', $sale->produce_type_id)
                                 ->first();
            
            if ($inventory) {
                $inventory->decrement('quantity', $sale->quantity);
                $inventory->decrement('available_quantity', $sale->quantity);
            }
        });
    }

    public static function generateSaleNumber($branchId): string
    {
        $branch = Branch::find($branchId);
        $year = date('Y');
        $month = date('m');
        
        $lastSale = self::where('branch_id', $branchId)
                       ->whereYear('created_at', $year)
                       ->whereMonth('created_at', $month)
                       ->latest('id')
                       ->first();
        
        $nextNumber = $lastSale ? (int)substr($lastSale->sale_number, -4) + 1 : 1;
        
        return $branch->code . '-SAL-' . $year . $month . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public static function generateInvoiceNumber(): string
    {
        $year = date('Y');
        $lastInvoice = self::whereYear('created_at', $year)
                          ->latest('id')
                          ->first();
        
        $nextNumber = $lastInvoice ? (int)substr($lastInvoice->invoice_number, -6) + 1 : 1;
        
        return 'INV-' . $year . '-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('sale_date', [$startDate, $endDate]);
    }
}