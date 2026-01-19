<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    use HasFactory;
    
    protected $table = 'inventory';

    protected $fillable = [
        'branch_id',
        'produce_type_id',
        'quantity',
        'reserved_quantity',
        'available_quantity',
        'minimum_stock',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'reserved_quantity' => 'decimal:2',
            'available_quantity' => 'decimal:2',
            'minimum_stock' => 'decimal:2',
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

    public function isLowStock(): bool
    {
        return $this->available_quantity <= $this->minimum_stock;
    }

    public function isOutOfStock(): bool
    {
        return $this->available_quantity <= 0;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->isOutOfStock()) {
            return 'out_of_stock';
        } elseif ($this->isLowStock()) {
            return 'low_stock';
        }
        return 'in_stock';
    }

    public function getStockStatusColorAttribute(): string
    {
        switch ($this->stock_status) {
            case 'out_of_stock':
                return 'red';
            case 'low_stock':
                return 'yellow';
            default:
                return 'green';
        }
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('available_quantity <= minimum_stock');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('available_quantity', '<=', 0);
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function reserveQuantity(float $quantity): bool
    {
        if ($this->available_quantity >= $quantity) {
            $this->available_quantity -= $quantity;
            $this->reserved_quantity += $quantity;
            return $this->save();
        }
        return false;
    }

    public function releaseReservedQuantity(float $quantity): bool
    {
        if ($this->reserved_quantity >= $quantity) {
            $this->reserved_quantity -= $quantity;
            $this->available_quantity += $quantity;
            return $this->save();
        }
        return false;
    }

    public function consumeReservedQuantity(float $quantity): bool
    {
        if ($this->reserved_quantity >= $quantity) {
            $this->reserved_quantity -= $quantity;
            $this->quantity -= $quantity;
            return $this->save();
        }
        return false;
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($inventory) {
            // Ensure available quantity doesn't go below 0
            if ($inventory->available_quantity < 0) {
                $inventory->available_quantity = 0;
            }
        });
    }
}