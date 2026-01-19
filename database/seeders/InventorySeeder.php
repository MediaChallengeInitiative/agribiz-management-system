<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Inventory;
use App\Models\ProduceType;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Inventory::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $produceTypes = ProduceType::all();
        $branches = Branch::all();
        
        $inventory = [];
        
        foreach ($branches as $branch) {
            foreach ($produceTypes as $produceType) {
                // Not all branches will have all produce types
                if (rand(1, 10) <= 8) { // 80% chance of having this produce type
                    
                    $currentStock = $this->getCurrentStock($produceType->name);
                    $minimumLevel = $this->getMinimumLevel($produceType->name);
                    $maximumLevel = $this->getMaximumLevel($produceType->name);
                    
                    // Ensure logical relationship: minimum <= current <= maximum
                    $minimumLevel = min($minimumLevel, $currentStock);
                    $maximumLevel = max($maximumLevel, $currentStock);
                    
                    $reservedQty = rand(0, $currentStock * 0.2); // 0-20% of current stock reserved
                    $availableQty = $currentStock - $reservedQty;
                    
                    $inventory[] = [
                        'branch_id' => $branch->id,
                        'produce_type_id' => $produceType->id,
                        'quantity' => $currentStock,
                        'reserved_quantity' => $reservedQty,
                        'available_quantity' => $availableQty,
                        'minimum_stock' => $minimumLevel,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        Inventory::insert($inventory);

        $this->command->info('Created ' . count($inventory) . ' inventory records');
    }

    private function getCurrentStock($produceName)
    {
        $stockRanges = [
            'Coffee' => [500, 5000],
            'Maize' => [2000, 20000],
            'Beans' => [800, 8000],
            'Rice' => [1500, 15000],
            'Groundnuts' => [600, 6000],
            'Bananas' => [100, 1000], // bunches
            'Sweet Potatoes' => [1200, 12000],
            'Cassava' => [2000, 18000],
            'Irish Potatoes' => [1000, 10000],
            'Tomatoes' => [300, 3000],
            'Onions' => [800, 8000],
            'Cabbages' => [200, 2000], // pieces
            'Carrots' => [500, 5000],
            'Green Peppers' => [200, 2000],
            'Pineapples' => [150, 1500], // pieces
            'Mangoes' => [400, 4000],
            'Avocados' => [300, 3000], // pieces
            'Soybeans' => [600, 6000],
        ];

        $range = $stockRanges[$produceName] ?? [500, 5000];
        return rand($range[0], $range[1]);
    }

    private function getMinimumLevel($produceName)
    {
        $minimumRanges = [
            'Coffee' => [100, 500],
            'Maize' => [500, 2000],
            'Beans' => [200, 800],
            'Rice' => [300, 1500],
            'Groundnuts' => [150, 600],
            'Bananas' => [20, 100], // bunches
            'Sweet Potatoes' => [300, 1200],
            'Cassava' => [500, 2000],
            'Irish Potatoes' => [250, 1000],
            'Tomatoes' => [100, 300],
            'Onions' => [200, 800],
            'Cabbages' => [50, 200], // pieces
            'Carrots' => [150, 500],
            'Green Peppers' => [50, 200],
            'Pineapples' => [30, 150], // pieces
            'Mangoes' => [100, 400],
            'Avocados' => [80, 300], // pieces
            'Soybeans' => [150, 600],
        ];

        $range = $minimumRanges[$produceName] ?? [100, 500];
        return rand($range[0], $range[1]);
    }

    private function getMaximumLevel($produceName)
    {
        $maximumRanges = [
            'Coffee' => [8000, 15000],
            'Maize' => [25000, 50000],
            'Beans' => [10000, 20000],
            'Rice' => [18000, 35000],
            'Groundnuts' => [8000, 15000],
            'Bananas' => [1500, 3000], // bunches
            'Sweet Potatoes' => [15000, 30000],
            'Cassava' => [25000, 45000],
            'Irish Potatoes' => [12000, 25000],
            'Tomatoes' => [4000, 8000],
            'Onions' => [10000, 20000],
            'Cabbages' => [2500, 5000], // pieces
            'Carrots' => [6000, 12000],
            'Green Peppers' => [2500, 5000],
            'Pineapples' => [2000, 4000], // pieces
            'Mangoes' => [5000, 10000],
            'Avocados' => [4000, 8000], // pieces
            'Soybeans' => [8000, 15000],
        ];

        $range = $maximumRanges[$produceName] ?? [8000, 15000];
        return rand($range[0], $range[1]);
    }

    private function getStockStatus($currentStock, $minimumLevel)
    {
        if ($currentStock <= $minimumLevel) {
            return 'low';
        } elseif ($currentStock <= $minimumLevel * 1.5) {
            return 'medium';
        } else {
            return 'adequate';
        }
    }

    private function getStorageLocation()
    {
        $locations = [
            'Warehouse A - Section 1',
            'Warehouse A - Section 2',
            'Warehouse B - Cold Storage',
            'Warehouse B - Dry Storage',
            'Main Storage - Aisle 1',
            'Main Storage - Aisle 2',
            'Cold Room 1',
            'Cold Room 2',
            'Dry Storage Room',
            'External Storage Shed',
            'Processing Area Storage',
            'Quality Control Storage'
        ];

        return $locations[array_rand($locations)];
    }
}