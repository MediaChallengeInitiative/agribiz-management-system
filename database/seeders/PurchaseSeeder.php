<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Purchase;
use App\Models\Farmer;
use App\Models\ProduceType;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Purchase::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $farmers = Farmer::where('status', 'active')->get();
        $produceTypes = ProduceType::all();
        $branches = Branch::all();
        $users = User::all();
        
        // Price ranges per kg for different produce types (UGX)
        $priceRanges = [
            'Coffee' => [8000, 12000],
            'Maize' => [1500, 2500],
            'Beans' => [3000, 5000],
            'Rice' => [3500, 4500],
            'Groundnuts' => [4000, 6000],
            'Sweet Potatoes' => [1000, 1800],
            'Cassava' => [800, 1500],
            'Irish Potatoes' => [1500, 2500],
            'Tomatoes' => [2000, 4000],
            'Onions' => [2500, 3500],
            'Carrots' => [2000, 3000],
            'Green Peppers' => [3000, 5000],
            'Mangoes' => [1500, 2500],
            'Soybeans' => [3500, 5000],
        ];

        // Different pricing for pieces/bunches
        $pieceRanges = [
            'Bananas' => [15000, 25000], // per bunch
            'Cabbages' => [2000, 3500], // per piece
            'Pineapples' => [3000, 5000], // per piece
            'Avocados' => [1000, 2000], // per piece
        ];

        $purchases = [];
        
        for ($i = 1; $i <= 500; $i++) {
            $farmer = $farmers->random();
            $produceType = $produceTypes->random();
            $branch = $branches->random();
            $user = $users->random();
            
            // Determine quantity range based on produce type
            $quantity = $this->getQuantityRange($produceType->name);
            
            // Get price per unit
            $unitPrice = $this->getUnitPrice($produceType->name, $priceRanges, $pieceRanges);
            
            $totalAmount = $quantity * $unitPrice;
            
            // Generate purchase date within last 2 years
            $purchaseDate = fake()->dateTimeBetween('-2 years', 'now');
            
            $totalAmount = $quantity * $unitPrice;
            
            $purchases[] = [
                'purchase_number' => 'PUR' . date('Y', $purchaseDate->getTimestamp()) . str_pad($i, 4, '0', STR_PAD_LEFT),
                'farmer_id' => $farmer->id,
                'branch_id' => $branch->id,
                'produce_type_id' => $produceType->id,
                'quantity' => $quantity,
                'unit_price' => round($unitPrice, 2),
                'total_amount' => round($totalAmount, 2),
                'purchase_date' => $purchaseDate->format('Y-m-d'),
                'receipt_number' => 'RCP' . date('Y', $purchaseDate->getTimestamp()) . str_pad($i, 6, '0', STR_PAD_LEFT),
                'linked_to_loan' => rand(1, 10) > 8, // 20% chance of being linked to a loan
                'loan_id' => null, // We'll set this separately for linked purchases
                'notes' => $this->generatePurchaseNotes($produceType->name),
                'recorded_by' => $user->id,
                'created_at' => $purchaseDate,
                'updated_at' => $purchaseDate,
            ];
        }

        // Insert in chunks for better performance
        collect($purchases)->chunk(100)->each(function ($chunk) {
            Purchase::insert($chunk->toArray());
        });

        $this->command->info('Created ' . count($purchases) . ' purchases');
    }

    private function getQuantityRange($produceName)
    {
        $quantities = [
            'Coffee' => [50, 500],
            'Maize' => [100, 1000],
            'Beans' => [50, 300],
            'Rice' => [100, 800],
            'Groundnuts' => [50, 400],
            'Bananas' => [5, 50], // bunches
            'Sweet Potatoes' => [100, 800],
            'Cassava' => [200, 1000],
            'Irish Potatoes' => [100, 600],
            'Tomatoes' => [50, 300],
            'Onions' => [50, 400],
            'Cabbages' => [10, 100], // pieces
            'Carrots' => [50, 300],
            'Green Peppers' => [20, 150],
            'Pineapples' => [10, 80], // pieces
            'Mangoes' => [50, 300],
            'Avocados' => [50, 400], // pieces
            'Soybeans' => [50, 300],
        ];

        $range = $quantities[$produceName] ?? [50, 200];
        return rand($range[0], $range[1]);
    }

    private function getUnitPrice($produceName, $priceRanges, $pieceRanges)
    {
        if (isset($priceRanges[$produceName])) {
            $range = $priceRanges[$produceName];
            return rand($range[0], $range[1]);
        }
        
        if (isset($pieceRanges[$produceName])) {
            $range = $pieceRanges[$produceName];
            return rand($range[0], $range[1]);
        }
        
        // Default range
        return rand(1000, 3000);
    }

    private function generatePurchaseNotes($produceName)
    {
        $notes = [
            "High quality $produceName",
            "Fresh $produceName delivered from farm",
            "Premium quality produce",
            "Organic $produceName, pesticide-free",
            "Premium $produceName for processing",
            "Fresh harvest, excellent condition",
            "Quality tested and approved",
            "Meets company quality standards",
            "Direct purchase from farmer"
        ];

        return $notes[array_rand($notes)];
    }
}