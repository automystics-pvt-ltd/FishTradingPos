<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Purchase;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        Purchase::create([
            'product_id' => 1,      // make sure product with ID 1 exists
            'party_id' => 1,        // make sure party with ID 1 exists
            'customer_id' => 1,     // make sure customer with ID 1 exists
            'price' => 200.00,
        ]);

        Purchase::create([
            'product_id' => 2,
            'party_id' => 2,
            'customer_id' => 1,
            'price' => 350.00,
        ]);
    }
}
