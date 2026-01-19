<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\ProduceType;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Sale::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $produceTypes = ProduceType::all();
        $branches = Branch::all();
        $users = User::all();
        
        // Sale price ranges (higher than purchase prices for profit)
        $priceRanges = [
            'Coffee' => [10000, 15000],
            'Maize' => [2000, 3000],
            'Beans' => [4000, 6500],
            'Rice' => [4500, 5500],
            'Groundnuts' => [5000, 7500],
            'Sweet Potatoes' => [1200, 2200],
            'Cassava' => [1000, 1800],
            'Irish Potatoes' => [2000, 3200],
            'Tomatoes' => [2500, 5000],
            'Onions' => [3000, 4500],
            'Carrots' => [2500, 3800],
            'Green Peppers' => [4000, 6500],
            'Mangoes' => [2000, 3500],
            'Soybeans' => [4500, 6500],
        ];

        $pieceRanges = [
            'Bananas' => [18000, 30000], // per bunch
            'Cabbages' => [2500, 4500], // per piece
            'Pineapples' => [4000, 6500], // per piece
            'Avocados' => [1500, 2500], // per piece
        ];

        $customerTypes = [
            'Wholesale' => 0.9, // 10% discount for wholesale
            'Retail' => 1.0,    // Regular price
            'Export' => 1.2,    // 20% premium for export
            'Processing' => 0.95 // 5% discount for processors
        ];

        $customers = [
            'Kampala Wholesale Market',
            'Fresh Foods Ltd',
            'Uganda Export Company',
            'Green Valley Processors',
            'City Market Vendors',
            'Nakawa Market',
            'Quality Foods Export',
            'Farm Fresh Retailers',
            'Premium Produce Ltd',
            'East Africa Trading Co',
            'Local Restaurants Group',
            'Supermarket Chain Ltd',
            'Food Processing Industries',
            'Export Partners Uganda',
            'Regional Distributors'
        ];

        $sales = [];
        
        for ($i = 1; $i <= 400; $i++) {
            $produceType = $produceTypes->random();
            $branch = $branches->random();
            $user = $users->random();
            $customerType = array_rand($customerTypes);
            $priceMultiplier = $customerTypes[$customerType];
            
            // Determine quantity range based on customer type
            $quantity = $this->getQuantityRange($produceType->name, $customerType);
            
            // Get base price per unit
            $basePrice = $this->getUnitPrice($produceType->name, $priceRanges, $pieceRanges);
            
            // Apply customer type pricing
            $unitPrice = $basePrice * $priceMultiplier;
            $totalAmount = $quantity * $unitPrice;
            
            // Generate sale date within last 2 years
            $saleDate = fake()->dateTimeBetween('-2 years', 'now');
            
            $sales[] = [
                'sale_number' => 'SAL' . date('Y', $saleDate->getTimestamp()) . str_pad($i, 4, '0', STR_PAD_LEFT),
                'branch_id' => $branch->id,
                'produce_type_id' => $produceType->id,
                'quantity' => $quantity,
                'unit_price' => round($unitPrice, 2),
                'total_amount' => round($totalAmount, 2),
                'customer_name' => $customers[array_rand($customers)],
                'customer_phone' => '+256' . rand(700000000, 799999999),
                'sale_date' => $saleDate->format('Y-m-d'),
                'invoice_number' => 'INV' . date('Y', $saleDate->getTimestamp()) . str_pad($i, 6, '0', STR_PAD_LEFT),
                'notes' => $this->generateSaleNotes($customerType, $produceType->name),
                'recorded_by' => $user->id,
                'created_at' => $saleDate,
                'updated_at' => $saleDate,
            ];
        }

        // Insert in chunks for better performance
        collect($sales)->chunk(100)->each(function ($chunk) {
            Sale::insert($chunk->toArray());
        });

        $this->command->info('Created ' . count($sales) . ' sales');
    }

    private function getQuantityRange($produceName, $customerType)
    {
        $baseQuantities = [
            'Coffee' => [100, 2000],
            'Maize' => [500, 5000],
            'Beans' => [200, 1500],
            'Rice' => [300, 3000],
            'Groundnuts' => [150, 2000],
            'Bananas' => [20, 200], // bunches
            'Sweet Potatoes' => [300, 3000],
            'Cassava' => [500, 4000],
            'Irish Potatoes' => [300, 2500],
            'Tomatoes' => [100, 1000],
            'Onions' => [150, 1500],
            'Cabbages' => [50, 500], // pieces
            'Carrots' => [100, 1000],
            'Green Peppers' => [50, 500],
            'Pineapples' => [30, 300], // pieces
            'Mangoes' => [100, 1000],
            'Avocados' => [100, 1000], // pieces
            'Soybeans' => [100, 1000],
        ];

        $range = $baseQuantities[$produceName] ?? [100, 500];
        
        // Adjust quantity based on customer type
        $multiplier = [
            'Wholesale' => 2.0,
            'Retail' => 1.0,
            'Export' => 3.0,
            'Processing' => 2.5
        ][$customerType] ?? 1.0;

        return rand(
            intval($range[0] * $multiplier),
            intval($range[1] * $multiplier)
        );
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
        return rand(1500, 4000);
    }

    private function getPaymentStatus($customerType)
    {
        // Different payment patterns by customer type
        $patterns = [
            'Wholesale' => ['paid' => 85, 'pending' => 10, 'partial' => 5],
            'Retail' => ['paid' => 95, 'pending' => 3, 'partial' => 2],
            'Export' => ['paid' => 90, 'pending' => 8, 'partial' => 2],
            'Processing' => ['paid' => 80, 'pending' => 15, 'partial' => 5]
        ];

        $pattern = $patterns[$customerType];
        $rand = rand(1, 100);
        
        if ($rand <= $pattern['paid']) return 'paid';
        if ($rand <= $pattern['paid'] + $pattern['pending']) return 'pending';
        return 'partial';
    }

    private function getDeliveryDate($saleDate)
    {
        // Delivery within 1-7 days of sale
        $deliveryDate = clone $saleDate;
        $deliveryDate->modify('+' . rand(1, 7) . ' days');
        return $deliveryDate->format('Y-m-d');
    }

    private function generateSaleNotes($customerType, $produceName)
    {
        $notes = [
            "Bulk $customerType order of premium $produceName",
            "$customerType customer - regular buyer",
            "High quality $produceName for $customerType market",
            "Express delivery requested for $produceName",
            "$customerType order - quality grade A",
            "Long-term $customerType contract delivery",
            "Premium $produceName for $customerType distribution",
            "Urgent $customerType order fulfilled",
            "Quality $produceName meeting $customerType standards",
            "Repeat $customerType customer order"
        ];

        return $notes[array_rand($notes)];
    }
}