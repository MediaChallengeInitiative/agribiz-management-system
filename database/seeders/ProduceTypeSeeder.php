<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProduceType;
use Illuminate\Support\Facades\DB;

class ProduceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ProduceType::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $produceTypes = [
            [
                'name' => 'Coffee',
                'description' => 'High-quality Arabica and Robusta coffee beans',
                'unit' => 'kg',
                'current_price' => 10000,
                'minimum_price' => 8000,
                'maximum_price' => 15000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Maize',
                'description' => 'Yellow and white corn varieties',
                'unit' => 'kg',
                'current_price' => 2000,
                'minimum_price' => 1500,
                'maximum_price' => 3000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Beans',
                'description' => 'Common beans, kidney beans, and other legumes',
                'unit' => 'kg',
                'current_price' => 4000,
                'minimum_price' => 3000,
                'maximum_price' => 6500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rice',
                'description' => 'Local and imported rice varieties',
                'unit' => 'kg',
                'current_price' => 4500,
                'minimum_price' => 3500,
                'maximum_price' => 5500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Groundnuts',
                'description' => 'Peanuts and groundnut varieties',
                'unit' => 'kg',
                'current_price' => 5000,
                'minimum_price' => 4000,
                'maximum_price' => 7500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bananas',
                'description' => 'Cooking bananas (matooke) and sweet bananas',
                'unit' => 'bunch',
                'current_price' => 20000,
                'minimum_price' => 15000,
                'maximum_price' => 30000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sweet Potatoes',
                'description' => 'Orange and white sweet potato varieties',
                'unit' => 'kg',
                'current_price' => 1500,
                'minimum_price' => 1000,
                'maximum_price' => 2200,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cassava',
                'description' => 'Fresh cassava roots and processed cassava',
                'unit' => 'kg',
                'current_price' => 1200,
                'minimum_price' => 800,
                'maximum_price' => 1800,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Irish Potatoes',
                'description' => 'High-quality Irish potato varieties',
                'unit' => 'kg',
                'current_price' => 2000,
                'minimum_price' => 1500,
                'maximum_price' => 3200,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tomatoes',
                'description' => 'Fresh tomatoes for local and export markets',
                'unit' => 'kg',
                'current_price' => 3000,
                'minimum_price' => 2000,
                'maximum_price' => 5000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Onions',
                'description' => 'Red and white onion varieties',
                'unit' => 'kg',
                'current_price' => 3500,
                'minimum_price' => 2500,
                'maximum_price' => 4500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cabbages',
                'description' => 'Fresh cabbages for domestic consumption',
                'unit' => 'piece',
                'current_price' => 3000,
                'minimum_price' => 2000,
                'maximum_price' => 4500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Carrots',
                'description' => 'Fresh carrots for local markets',
                'unit' => 'kg',
                'current_price' => 2500,
                'minimum_price' => 2000,
                'maximum_price' => 3800,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Green Peppers',
                'description' => 'Bell peppers and hot peppers',
                'unit' => 'kg',
                'current_price' => 4500,
                'minimum_price' => 3000,
                'maximum_price' => 6500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pineapples',
                'description' => 'Sweet pineapples for domestic and export markets',
                'unit' => 'piece',
                'current_price' => 5000,
                'minimum_price' => 3000,
                'maximum_price' => 6500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mangoes',
                'description' => 'Various mango varieties',
                'unit' => 'kg',
                'current_price' => 2500,
                'minimum_price' => 1500,
                'maximum_price' => 3500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Avocados',
                'description' => 'High-quality avocados for export',
                'unit' => 'piece',
                'current_price' => 2000,
                'minimum_price' => 1000,
                'maximum_price' => 2500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Soybeans',
                'description' => 'Protein-rich soybeans for processing',
                'unit' => 'kg',
                'current_price' => 5000,
                'minimum_price' => 3500,
                'maximum_price' => 6500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        ProduceType::insert($produceTypes);

        $this->command->info('Created ' . count($produceTypes) . ' produce types');
    }
}