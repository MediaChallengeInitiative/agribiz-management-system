<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProduceType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'grade',
        'unit',
        'current_price',
        'minimum_price',
        'maximum_price',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'current_price' => 'decimal:2',
            'minimum_price' => 'decimal:2',
            'maximum_price' => 'decimal:2',
        ];
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function inventory(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->grade ? "{$this->name} ({$this->grade})" : $this->name;
    }

    public function updatePriceHistory($newPrice)
    {
        // You can implement price history tracking here if needed
        $this->current_price = $newPrice;
        $this->save();
    }
}