<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Farmer;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;

class FarmerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Farmer::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $branches = Branch::all();
        $locations = [
            'Kampala Central', 'Wandegeya', 'Makerere', 'Nakawa', 'Rubaga',
            'Kawempe', 'Makindye', 'Bukoto', 'Ntinda', 'Kira',
            'Entebbe', 'Wakiso', 'Mukono', 'Jinja', 'Mbale',
            'Gulu', 'Mbarara', 'Fort Portal', 'Kasese', 'Arua'
        ];

        $firstNames = [
            'John', 'Mary', 'David', 'Sarah', 'Peter', 'Grace', 'Paul', 'Ruth',
            'Moses', 'Rebecca', 'James', 'Esther', 'Samuel', 'Joyce', 'Daniel',
            'Agnes', 'Joseph', 'Faith', 'Michael', 'Mercy', 'Robert', 'Helen',
            'Charles', 'Rose', 'Francis', 'Catherine', 'Emmanuel', 'Margaret'
        ];

        $lastNames = [
            'Mukasa', 'Nakato', 'Ssali', 'Namusoke', 'Wasswa', 'Nakimuli',
            'Kato', 'Namubiru', 'Mulongo', 'Namatovu', 'Ssekamate', 'Nakitto',
            'Lubega', 'Nalubega', 'Katende', 'Nakabuye', 'Sserugo', 'Nakayima',
            'Kabuye', 'Nansubuga', 'Sentongo', 'Nabukera', 'Kyeyune', 'Namuli'
        ];

        $farmers = [];
        
        for ($i = 1; $i <= 150; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $nationalId = 'CM' . str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT) . 'PE';
            $phone = '+256' . rand(700000000, 799999999);
            
            $farmers[] = [
                'farmer_code' => 'FMR' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'first_name' => $firstName,
                'last_name' => $lastName,
                'national_id' => $nationalId,
                'phone' => $phone,
                'email' => strtolower($firstName . '.' . $lastName . $i . '@example.com'),
                'address' => rand(1, 999) . ' ' . $locations[array_rand($locations)] . ' Road, Kampala',
                'location' => $locations[array_rand($locations)],
                'branch_id' => $branches->random()->id,
                'status' => rand(1, 10) > 8 ? 'inactive' : 'active', // 80% active
                'registration_date' => now()->subDays(rand(1, 1095))->format('Y-m-d'), // Last 3 years
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert in chunks for better performance
        collect($farmers)->chunk(50)->each(function ($chunk) {
            Farmer::insert($chunk->toArray());
        });

        $this->command->info('Created ' . count($farmers) . ' farmers');
    }
}