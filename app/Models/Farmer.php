<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farmer extends Model
{
    use HasFactory;

    protected $fillable = [
        'farmer_code',
        'first_name',
        'last_name',
        'national_id',
        'phone',
        'email',
        'address',
        'location',
        'photo_path',
        'branch_id',
        'status',
        'registration_date',
    ];

    protected function casts(): array
    {
        return [
            'registration_date' => 'date',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function getTotalLoansAttribute(): float
    {
        return $this->loans()->sum('amount');
    }

    public function getOutstandingBalanceAttribute(): float
    {
        return $this->loans()->where('status', '!=', 'cleared')->sum('balance');
    }

    public function getTotalPurchasesAttribute(): float
    {
        return $this->purchases()->sum('total_amount');
    }

    public function hasActiveLoans(): bool
    {
        return $this->loans()->whereIn('status', ['active', 'partial', 'overdue'])->exists();
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}