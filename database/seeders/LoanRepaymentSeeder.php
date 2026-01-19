<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LoanRepayment;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LoanRepaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        LoanRepayment::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $loans = Loan::whereIn('status', ['partial', 'cleared', 'overdue'])->get();
        $users = User::all();
        
        $paymentMethods = ['cash', 'bank_transfer', 'mobile_money', 'produce'];
        $repayments = [];
        
        foreach ($loans as $loan) {
            // Calculate how much has been paid based on amount_paid
            $totalPaid = $loan->amount_paid;
            
            if ($totalPaid > 0) {
                // Generate multiple repayment records for this loan
                $numberOfPayments = rand(1, min(8, 12));
                $remainingAmount = $totalPaid;
                
                for ($i = 0; $i < $numberOfPayments && $remainingAmount > 0; $i++) {
                    // Calculate payment amount (last payment gets the remainder)
                    if ($i === $numberOfPayments - 1) {
                        $paymentAmount = $remainingAmount;
                    } else {
                        $paymentAmount = rand(10000, min($remainingAmount, $totalPaid / $numberOfPayments * 1.5));
                    }
                    
                    if ($paymentAmount <= 0) break;
                    
                    $remainingAmount -= $paymentAmount;
                    
                    // Generate payment date between loan issue and now
                    $minDate = $loan->issue_date;
                    $maxDate = min(now()->toDateString(), $loan->due_date);
                    $paymentDate = fake()->dateTimeBetween($minDate, $maxDate);
                    
                    $paymentMethod = $paymentMethods[array_rand($paymentMethods)];
                    $receiver = $users->random();
                    
                    $repaymentData = [
                        'receipt_number' => 'RCP' . date('Y', $paymentDate->getTimestamp()) . str_pad(count($repayments) + 1, 6, '0', STR_PAD_LEFT),
                        'loan_id' => $loan->id,
                        'amount' => round($paymentAmount, 2),
                        'payment_method' => $paymentMethod,
                        'payment_date' => $paymentDate->format('Y-m-d'),
                        'notes' => $this->generatePaymentNotes($paymentMethod),
                        'received_by' => $receiver->id,
                        'created_at' => $paymentDate,
                        'updated_at' => $paymentDate,
                    ];

                    // Add produce-specific fields if payment method is produce
                    if ($paymentMethod === 'produce') {
                        $repaymentData['produce_type'] = $this->getRandomProduceType();
                        $repaymentData['produce_quantity'] = rand(50, 500);
                        $repaymentData['produce_price'] = rand(2000, 8000);
                    }
                    
                    $repayments[] = $repaymentData;
                }
            }
        }

        // Separate produce and non-produce payments for proper insertion
        $nonProducePayments = [];
        $producePayments = [];
        
        foreach ($repayments as $repayment) {
            if ($repayment['payment_method'] === 'produce') {
                $producePayments[] = $repayment;
            } else {
                // Remove produce-specific fields for non-produce payments
                unset($repayment['produce_type'], $repayment['produce_quantity'], $repayment['produce_price']);
                $nonProducePayments[] = $repayment;
            }
        }
        
        // Insert non-produce payments
        if (!empty($nonProducePayments)) {
            collect($nonProducePayments)->chunk(100)->each(function ($chunk) {
                LoanRepayment::insert($chunk->toArray());
            });
        }
        
        // Insert produce payments
        if (!empty($producePayments)) {
            collect($producePayments)->chunk(100)->each(function ($chunk) {
                LoanRepayment::insert($chunk->toArray());
            });
        }

        $this->command->info('Created ' . count($repayments) . ' loan repayments');
    }

    private function generatePaymentNotes($paymentMethod)
    {
        $notes = [
            'cash' => [
                'Cash payment at branch office',
                'Cash deposit confirmed',
                'Payment received in cash',
                'Cash transaction completed',
            ],
            'bank_transfer' => [
                'Bank transfer confirmed',
                'Electronic transfer received',
                'Wire transfer completed',
                'Online banking payment',
            ],
            'mobile_money' => [
                'Mobile money transfer received',
                'MTN Mobile Money payment',
                'Airtel Money transaction',
                'M-Pesa payment confirmed',
            ],
            'produce' => [
                'Payment in produce as agreed',
                'Produce delivered and valued',
                'Crop payment accepted',
                'In-kind payment processed',
            ],
        ];

        $methodNotes = $notes[$paymentMethod] ?? ['Payment received'];
        return $methodNotes[array_rand($methodNotes)];
    }

    private function getRandomProduceType()
    {
        $produceTypes = [
            'Coffee', 'Maize', 'Beans', 'Rice', 'Groundnuts',
            'Sweet Potatoes', 'Cassava', 'Irish Potatoes',
            'Tomatoes', 'Onions', 'Soybeans'
        ];

        return $produceTypes[array_rand($produceTypes)];
    }
}