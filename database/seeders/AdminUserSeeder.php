<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Branch;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'administrator')->first();
        $headOffice = Branch::where('code', 'HQ')->first();

        $admin = User::firstOrCreate(
            ['email' => 'admin@agribusiness.com'],
            [
                'name' => 'System Administrator',
                'email' => 'admin@agribusiness.com',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'branch_id' => $headOffice->id,
                'phone' => '+256 700 000 000',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // Create branch managers
        $branches = Branch::where('code', '!=', 'HQ')->get();
        $managerRole = Role::where('name', 'branch_manager')->first();

        foreach ($branches as $branch) {
            User::firstOrCreate(
                ['email' => strtolower($branch->code) . '@agribusiness.com'],
                [
                    'name' => $branch->manager_name,
                    'email' => strtolower($branch->code) . '@agribusiness.com',
                    'password' => Hash::make('password'),
                    'role_id' => $managerRole->id,
                    'branch_id' => $branch->id,
                    'phone' => $branch->phone,
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
        }

        // Create sample data entry officers
        $dataEntryRole = Role::where('name', 'data_entry_officer')->first();
        
        User::firstOrCreate(
            ['email' => 'dataentry@agribusiness.com'],
            [
                'name' => 'Data Entry Officer',
                'email' => 'dataentry@agribusiness.com',
                'password' => Hash::make('password'),
                'role_id' => $dataEntryRole->id,
                'branch_id' => $headOffice->id,
                'phone' => '+256 700 000 010',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Users created:');
        $this->command->info('Admin: admin@agribusiness.com / password');
        $this->command->info('Data Entry: dataentry@agribusiness.com / password');
        foreach ($branches as $branch) {
            $this->command->info($branch->name . ' Manager: ' . strtolower($branch->code) . '@agribusiness.com / password');
        }
    }
}