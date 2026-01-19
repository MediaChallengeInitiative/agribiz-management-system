<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_number',
        'farmer_id',
        'branch_id',
        'type',
        'amount',
        'interest_rate',
        'total_amount',
        'issue_date',
        'due_date',
        'repayment_terms',
        'amount_paid',
        'balance',
        'status',
        'purpose',
        'notes',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'amount' => 'decimal:2',
            'interest_rate' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'balance' => 'decimal:2',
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

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function repayments(): HasMany
    {
        return $this->hasMany(LoanRepayment::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function calculateTotalAmount(): float
    {
        return $this->amount * (1 + ($this->interest_rate / 100));
    }

    public function calculateBalance(): float
    {
        return $this->total_amount - $this->amount_paid;
    }

    public function updateBalance(): void
    {
        $this->amount_paid = $this->repayments()->sum('amount');
        $this->balance = $this->calculateBalance();
        
        // Update status based on balance
        if ($this->balance <= 0) {
            $this->status = 'cleared';
        } elseif ($this->amount_paid > 0) {
            $this->status = $this->isOverdue() ? 'overdue' : 'partial';
        } else {
            $this->status = $this->isOverdue() ? 'overdue' : 'active';
        }
        
        $this->save();
    }

    public function isOverdue(): bool
    {
        return $this->due_date->isPast() && $this->balance > 0;
    }

    public function getDaysOverdueAttribute(): int
    {
        return $this->isOverdue() ? $this->due_date->diffInDays(now()) : 0;
    }

    public function getCompletionPercentageAttribute(): float
    {
        return $this->total_amount > 0 ? ($this->amount_paid / $this->total_amount) * 100 : 0;
    }

    public function canReceiveRepayment(): bool
    {
        return in_array($this->status, ['active', 'partial', 'overdue']) && $this->balance > 0;
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['active', 'partial', 'overdue']);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue')
                    ->orWhere(function($q) {
                        $q->whereIn('status', ['active', 'partial'])
                          ->where('due_date', '<', now());
                    });
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($loan) {
            if (empty($loan->loan_number)) {
                $loan->loan_number = self::generateLoanNumber($loan->branch_id);
            }
            
            if (empty($loan->total_amount)) {
                $loan->total_amount = $loan->calculateTotalAmount();
            }
            
            if (empty($loan->balance)) {
                $loan->balance = $loan->total_amount;
            }
        });
    }

    public static function generateLoanNumber($branchId): string
    {
        $branch = Branch::find($branchId);
        $year = date('Y');
        $lastLoan = self::where('branch_id', $branchId)
                       ->whereYear('created_at', $year)
                       ->latest('id')
                       ->first();
        
        $nextNumber = $lastLoan ? (int)substr($lastLoan->loan_number, -4) + 1 : 1;
        
        return $branch->code . '-LN-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}