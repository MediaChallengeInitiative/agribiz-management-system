<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'name' => 'Head Office',
                'code' => 'HQ',
                'address' => 'Main Street, City Center, Kampala',
                'phone' => '+256 700 000 001',
                'email' => 'headoffice@agribusiness.com',
                'manager_name' => 'John Mubiru',
                'status' => 'active'
            ],
            [
                'name' => 'Mukono Branch',
                'code' => 'MKN',
                'address' => 'Gulu Road, Mukono Town',
                'phone' => '+256 700 000 002',
                'email' => 'mukono@agribusiness.com',
                'manager_name' => 'Sarah Nakato',
                'status' => 'active'
            ],
            [
                'name' => 'Mbarara Branch',
                'code' => 'MBR',
                'address' => 'High Street, Mbarara',
                'phone' => '+256 700 000 003',
                'email' => 'mbarara@agribusiness.com',
                'manager_name' => 'Peter Tumwine',
                'status' => 'active'
            ],
            [
                'name' => 'Gulu Branch',
                'code' => 'GUL',
                'address' => 'Main Road, Gulu Town',
                'phone' => '+256 700 000 004',
                'email' => 'gulu@agribusiness.com',
                'manager_name' => 'Grace Achan',
                'status' => 'active'
            ]
        ];

        foreach ($branches as $branch) {
            Branch::firstOrCreate(['code' => $branch['code']], $branch);
        }
    }
}