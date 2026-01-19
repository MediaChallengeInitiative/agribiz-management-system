<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Loan;
use App\Models\Farmer;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LoanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Loan::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $farmers = Farmer::where('status', 'active')->get();
        $branches = Branch::all();
        $users = User::all();
        
        $loans = [];
        
        for ($i = 1; $i <= 200; $i++) {
            $farmer = $farmers->random();
            $branch = $branches->random();
            $approver = $users->random();
            
            $loanTypes = ['cash', 'input'];
            $type = $loanTypes[array_rand($loanTypes)];
            
            $amount = rand(50000, 2000000);
            $interestRate = rand(8, 18) + (rand(0, 9) / 10); // 8.0% to 18.9%
            $totalAmount = $amount * (1 + ($interestRate / 100));
            
            $issueDate = now()->subDays(rand(10, 730));
            $dueDate = $issueDate->copy()->addMonths(rand(6, 36));
            
            $repaymentTerms = ['cash', 'produce', 'mixed'];
            $repaymentTerm = $repaymentTerms[array_rand($repaymentTerms)];
            
            // Calculate payment progress
            $paymentProgress = rand(0, 100) / 100; // 0% to 100% paid
            $amountPaid = $totalAmount * $paymentProgress;
            $balance = $totalAmount - $amountPaid;
            
            // Determine status based on balance and due date
            $status = $this->determineStatus($balance, $dueDate, $totalAmount);
            
            $loans[] = [
                'loan_number' => 'LN' . date('Y', $issueDate->timestamp) . str_pad($i, 4, '0', STR_PAD_LEFT),
                'farmer_id' => $farmer->id,
                'branch_id' => $branch->id,
                'type' => $type,
                'amount' => round($amount, 2),
                'interest_rate' => $interestRate,
                'total_amount' => round($totalAmount, 2),
                'issue_date' => $issueDate->format('Y-m-d'),
                'due_date' => $dueDate->format('Y-m-d'),
                'repayment_terms' => $repaymentTerm,
                'amount_paid' => round($amountPaid, 2),
                'balance' => round($balance, 2),
                'status' => $status,
                'purpose' => $this->generateLoanPurpose($type),
                'notes' => $this->generateLoanNotes(),
                'approved_by' => $approver->id,
                'created_at' => $issueDate,
                'updated_at' => now(),
            ];
        }

        // Insert in chunks for better performance
        collect($loans)->chunk(50)->each(function ($chunk) {
            Loan::insert($chunk->toArray());
        });

        $this->command->info('Created ' . count($loans) . ' loans');
    }

    private function determineStatus($balance, $dueDate, $originalAmount)
    {
        if ($balance <= 100) { // Allow for small rounding differences
            return 'cleared';
        }
        
        if ($dueDate->isPast()) {
            return 'overdue';
        }
        
        if ($balance < $originalAmount) {
            return 'partial';
        }
        
        return 'active';
    }

    private function generateLoanPurpose($type)
    {
        $purposes = [
            'cash' => [
                'Emergency medical expenses',
                'School fees payment',
                'Home improvement',
                'Business expansion',
                'Farm equipment purchase',
                'Livestock purchase',
            ],
            'input' => [
                'Purchase of seeds and fertilizers',
                'Pesticides and herbicides',
                'Irrigation equipment',
                'Farm tools and machinery',
                'Greenhouse construction materials',
                'Soil improvement materials',
            ],
        ];

        $typePurposes = $purposes[$type];
        return $typePurposes[array_rand($typePurposes)];
    }

    private function generateLoanNotes()
    {
        $notes = [
            'Loan approved after thorough assessment',
            'Farmer has good credit history',
            'Collateral provided as security',
            'Regular monitoring required',
            'Payment schedule agreed upon',
            'Documents verified and complete',
            'First-time borrower',
            'Renewable loan facility',
            'Group guarantee provided',
            'Individual guarantee loan',
        ];

        return $notes[array_rand($notes)];
    }
}