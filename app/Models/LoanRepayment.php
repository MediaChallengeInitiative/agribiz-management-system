<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanRepayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number',
        'loan_id',
        'amount',
        'payment_method',
        'payment_date',
        'produce_type',
        'produce_quantity',
        'produce_price',
        'notes',
        'received_by',
    ];

    protected function casts(): array
    {
        return [
            'payment_date' => 'date',
            'amount' => 'decimal:2',
            'produce_quantity' => 'decimal:2',
            'produce_price' => 'decimal:2',
        ];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($repayment) {
            if (empty($repayment->receipt_number)) {
                $repayment->receipt_number = self::generateReceiptNumber();
            }
        });

        static::created(function ($repayment) {
            // Update loan balance after repayment
            $repayment->loan->updateBalance();
        });
    }

    public static function generateReceiptNumber(): string
    {
        $year = date('Y');
        $lastReceipt = self::whereYear('created_at', $year)
                          ->latest('id')
                          ->first();
        
        $nextNumber = $lastReceipt ? (int)substr($lastReceipt->receipt_number, -6) + 1 : 1;
        
        return 'RCP-' . $year . '-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}