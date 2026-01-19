<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ActivityLog::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $users = User::all();
        
        $activities = [
            'farmer' => [
                'created' => 'Created new farmer record',
                'updated' => 'Updated farmer information',
                'deleted' => 'Deleted farmer record',
                'activated' => 'Activated farmer account',
                'deactivated' => 'Deactivated farmer account',
            ],
            'loan' => [
                'created' => 'Created new loan application',
                'approved' => 'Approved loan application',
                'rejected' => 'Rejected loan application',
                'updated' => 'Updated loan information',
                'payment_received' => 'Received loan payment',
            ],
            'purchase' => [
                'created' => 'Created new purchase record',
                'updated' => 'Updated purchase information',
                'completed' => 'Completed purchase transaction',
                'cancelled' => 'Cancelled purchase order',
            ],
            'sale' => [
                'created' => 'Created new sale record',
                'updated' => 'Updated sale information',
                'completed' => 'Completed sale transaction',
                'shipped' => 'Shipped sale order',
            ],
            'inventory' => [
                'updated' => 'Updated inventory levels',
                'stock_in' => 'Added stock to inventory',
                'stock_out' => 'Removed stock from inventory',
                'low_stock_alert' => 'Generated low stock alert',
            ],
            'employee' => [
                'created' => 'Created new employee record',
                'updated' => 'Updated employee information',
                'salary_paid' => 'Processed salary payment',
                'terminated' => 'Terminated employee',
            ],
            'system' => [
                'login' => 'User logged in',
                'logout' => 'User logged out',
                'password_changed' => 'Changed password',
                'profile_updated' => 'Updated profile information',
                'backup_created' => 'Created system backup',
                'report_generated' => 'Generated system report',
            ],
        ];

        $logs = [];
        
        for ($i = 1; $i <= 1000; $i++) {
            $user = $users->random();
            $module = array_rand($activities);
            $moduleActivities = $activities[$module];
            $action = array_rand($moduleActivities);
            $description = $moduleActivities[$action];
            
            $timestamp = fake()->dateTimeBetween('-6 months', 'now');
            
            $logs[] = [
                'log_name' => $module,
                'description' => $description,
                'subject_type' => 'App\\Models\\' . ucfirst($module),
                'subject_id' => rand(1, 100),
                'causer_type' => 'App\\Models\\User',
                'causer_id' => $user->id,
                'properties' => json_encode($this->generateMetadata($module, $action)),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        // Insert in chunks for better performance
        collect($logs)->chunk(200)->each(function ($chunk) {
            ActivityLog::insert($chunk->toArray());
        });

        $this->command->info('Created ' . count($logs) . ' activity logs');
    }

    private function getRandomUserAgent()
    {
        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:121.0) Gecko/20100101 Firefox/121.0',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:121.0) Gecko/20100101 Firefox/121.0',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.1 Safari/605.1.15',
            'Mozilla/5.0 (iPhone; CPU iPhone OS 17_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.1 Mobile/15E148 Safari/604.1',
            'Mozilla/5.0 (iPad; CPU OS 17_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.1 Mobile/15E148 Safari/604.1',
        ];

        return $userAgents[array_rand($userAgents)];
    }

    private function generateMetadata($module, $action)
    {
        $metadata = [
            'timestamp' => now()->toISOString(),
            'session_id' => fake()->uuid(),
        ];

        switch ($module) {
            case 'farmer':
                $metadata['farmer_id'] = rand(1, 150);
                if ($action === 'updated') {
                    $metadata['fields_updated'] = ['phone', 'address'];
                }
                break;
                
            case 'loan':
                $metadata['loan_id'] = rand(1, 200);
                $metadata['amount'] = rand(50000, 2000000);
                if ($action === 'payment_received') {
                    $metadata['payment_amount'] = rand(10000, 500000);
                }
                break;
                
            case 'purchase':
                $metadata['purchase_id'] = rand(1, 500);
                $metadata['farmer_id'] = rand(1, 150);
                $metadata['produce_type'] = ['Coffee', 'Maize', 'Beans'][array_rand(['Coffee', 'Maize', 'Beans'])];
                break;
                
            case 'sale':
                $metadata['sale_id'] = rand(1, 400);
                $metadata['customer_type'] = ['Wholesale', 'Retail', 'Export'][array_rand(['Wholesale', 'Retail', 'Export'])];
                $metadata['amount'] = rand(100000, 5000000);
                break;
                
            case 'inventory':
                $metadata['produce_type_id'] = rand(1, 18);
                $metadata['branch_id'] = rand(1, 5);
                if (in_array($action, ['stock_in', 'stock_out'])) {
                    $metadata['quantity'] = rand(10, 1000);
                }
                break;
                
            case 'employee':
                $metadata['employee_id'] = rand(1, 75);
                if ($action === 'salary_paid') {
                    $metadata['amount'] = rand(200000, 1000000);
                    $metadata['period'] = now()->subMonth()->format('Y-m');
                }
                break;
        }

        return $metadata;
    }
}