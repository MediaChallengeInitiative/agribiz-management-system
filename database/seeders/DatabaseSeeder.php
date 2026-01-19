<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Core system data
            RolesAndPermissionsSeeder::class,
            BranchSeeder::class,
            AdminUserSeeder::class,
            
            // Master data
            ProduceTypeSeeder::class,
            
            // People data
            FarmerSeeder::class,
            EmployeeSeeder::class,
            
            // Financial data
            LoanSeeder::class,
            LoanRepaymentSeeder::class,
            
            // Transaction data
            PurchaseSeeder::class,
            SaleSeeder::class,
            
            // Operations data
            InventorySeeder::class,
            SalaryPaymentSeeder::class,
            
            // Audit data
            ActivityLogSeeder::class,
        ]);
    }
}
