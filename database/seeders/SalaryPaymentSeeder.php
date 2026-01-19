<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SalaryPayment;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SalaryPaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        SalaryPayment::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $employees = Employee::where('status', 'active')->get();
        $users = User::all();
        $payments = [];
        
        foreach ($employees as $employee) {
            // Create salary payments for the last 12 months
            for ($month = 12; $month >= 1; $month--) {
                $paymentDate = now()->subMonths($month);
                
                // Skip if employee was hired after this date
                if ($paymentDate->lt($employee->hire_date)) {
                    continue;
                }
                
                // Calculate salary components
                $baseSalary = $employee->base_salary;
                $user = $users->random();
                
                $payments[] = [
                    'payment_number' => 'PAY' . $paymentDate->format('Y') . str_pad(count($payments) + 1, 6, '0', STR_PAD_LEFT),
                    'employee_id' => $employee->id,
                    'amount' => $baseSalary,
                    'month' => $paymentDate->month,
                    'year' => $paymentDate->year,
                    'payment_date' => $paymentDate->endOfMonth()->format('Y-m-d'),
                    'payment_method' => $this->getPaymentMethod(),
                    'reference_number' => 'REF' . rand(100000, 999999),
                    'notes' => $this->getPaymentNotes($employee->position),
                    'processed_by' => $user->id,
                    'created_at' => $paymentDate->endOfMonth(),
                    'updated_at' => $paymentDate->endOfMonth(),
                ];
            }
        }

        // Insert in chunks for better performance
        collect($payments)->chunk(100)->each(function ($chunk) {
            SalaryPayment::insert($chunk->toArray());
        });

        $this->command->info('Created ' . count($payments) . ' salary payments');
    }


    private function getPaymentMethod()
    {
        $methods = ['bank_transfer', 'mobile_money', 'cash'];
        $weights = [70, 25, 5]; // 70% bank, 25% mobile money, 5% cash
        
        $rand = rand(1, 100);
        if ($rand <= 70) return 'bank_transfer';
        if ($rand <= 95) return 'mobile_money';
        return 'cash';
    }

    private function getPaymentNotes($position)
    {
        $notes = [
            'Regular monthly salary payment',
            'Salary processed successfully',
            'Monthly compensation disbursed',
            'Standard payroll payment',
            'Employee salary for the month',
            'Monthly wage payment completed',
        ];
        
        return $notes[array_rand($notes)];
    }
}