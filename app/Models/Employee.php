<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_number',
        'first_name',
        'last_name',
        'national_id',
        'phone',
        'email',
        'address',
        'position',
        'department',
        'branch_id',
        'base_salary',
        'hire_date',
        'termination_date',
        'status',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'hire_date' => 'date',
            'termination_date' => 'date',
            'base_salary' => 'decimal:2',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function salaryPayments(): HasMany
    {
        return $this->hasMany(SalaryPayment::class);
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function getLatestSalaryPayment()
    {
        return $this->salaryPayments()->latest('payment_date')->first();
    }

    public function getTotalSalaryPaid(): float
    {
        return $this->salaryPayments()->sum('amount');
    }

    public function getSalaryPaymentForMonth($month, $year)
    {
        return $this->salaryPayments()
                   ->where('month', $month)
                   ->where('year', $year)
                   ->first();
    }

    public function hasSalaryPaymentForMonth($month, $year): bool
    {
        return $this->salaryPayments()
                   ->where('month', $month)
                   ->where('year', $year)
                   ->exists();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($employee) {
            if (empty($employee->employee_number)) {
                $employee->employee_number = self::generateEmployeeNumber($employee->branch_id);
            }
        });
    }

    public static function generateEmployeeNumber($branchId): string
    {
        $branch = Branch::find($branchId);
        $year = date('Y');
        $lastEmployee = self::where('branch_id', $branchId)
                           ->whereYear('created_at', $year)
                           ->latest('id')
                           ->first();
        
        $nextNumber = $lastEmployee ? (int)substr($lastEmployee->employee_number, -4) + 1 : 1;
        
        return $branch->code . '-EMP-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}