<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Employee::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $branches = Branch::all();
        
        $positions = [
            'Branch Manager' => [60000, 120000],
            'Assistant Manager' => [45000, 80000],
            'Field Officer' => [35000, 60000],
            'Accountant' => [40000, 70000],
            'Agricultural Extension Officer' => [35000, 65000],
            'Loan Officer' => [30000, 55000],
            'Customer Service Representative' => [25000, 45000],
            'Store Keeper' => [25000, 40000],
            'Security Guard' => [20000, 35000],
            'Driver' => [25000, 40000],
            'Cleaner' => [18000, 30000],
            'Quality Control Officer' => [35000, 60000],
        ];

        $firstNames = [
            'John', 'Mary', 'David', 'Sarah', 'Peter', 'Grace', 'Paul', 'Ruth',
            'Moses', 'Rebecca', 'James', 'Esther', 'Samuel', 'Joyce', 'Daniel',
            'Agnes', 'Joseph', 'Faith', 'Michael', 'Mercy', 'Robert', 'Helen',
            'Charles', 'Rose', 'Francis', 'Catherine', 'Emmanuel', 'Margaret',
            'William', 'Alice', 'George', 'Florence', 'Richard', 'Martha'
        ];

        $lastNames = [
            'Mukasa', 'Nakato', 'Ssali', 'Namusoke', 'Wasswa', 'Nakimuli',
            'Kato', 'Namubiru', 'Mulongo', 'Namatovu', 'Ssekamate', 'Nakitto',
            'Lubega', 'Nalubega', 'Katende', 'Nakabuye', 'Sserugo', 'Nakayima',
            'Kabuye', 'Nansubuga', 'Sentongo', 'Nabukera', 'Kyeyune', 'Namuli'
        ];

        $employees = [];
        
        for ($i = 1; $i <= 75; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $position = array_rand($positions);
            $salaryRange = $positions[$position];
            $salary = rand($salaryRange[0], $salaryRange[1]);
            $nationalId = 'CM' . str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT) . 'PE';
            $phone = '+256' . rand(700000000, 799999999);
            
            $employees[] = [
                'employee_number' => 'EMP' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'first_name' => $firstName,
                'last_name' => $lastName,
                'national_id' => $nationalId,
                'phone' => $phone,
                'email' => strtolower($firstName . '.' . $lastName . $i . '@agribusiness.com'),
                'position' => $position,
                'department' => $this->getDepartmentForPosition($position),
                'base_salary' => $salary,
                'hire_date' => now()->subDays(rand(30, 1095))->format('Y-m-d'), // Last 3 years
                'address' => rand(1, 999) . ' ' . $this->getRandomLocation() . ', Kampala',
                'branch_id' => $branches->random()->id,
                'status' => rand(1, 20) > 18 ? 'terminated' : 'active', // 90% active
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert in chunks for better performance
        collect($employees)->chunk(25)->each(function ($chunk) {
            Employee::insert($chunk->toArray());
        });

        $this->command->info('Created ' . count($employees) . ' employees');
    }

    private function getDepartmentForPosition($position)
    {
        $departments = [
            'Branch Manager' => 'Management',
            'Assistant Manager' => 'Management',
            'Field Officer' => 'Operations',
            'Accountant' => 'Finance',
            'Agricultural Extension Officer' => 'Operations',
            'Loan Officer' => 'Finance',
            'Customer Service Representative' => 'Customer Service',
            'Store Keeper' => 'Operations',
            'Security Guard' => 'Security',
            'Driver' => 'Operations',
            'Cleaner' => 'Maintenance',
            'Quality Control Officer' => 'Operations',
        ];

        return $departments[$position] ?? 'General';
    }

    private function getRandomLocation()
    {
        $locations = [
            'Kampala Central', 'Wandegeya', 'Makerere', 'Nakawa', 'Rubaga',
            'Kawempe', 'Makindye', 'Bukoto', 'Ntinda', 'Kira',
            'Entebbe Road', 'Ggaba Road', 'Bombo Road', 'Jinja Road'
        ];

        return $locations[array_rand($locations)];
    }
}