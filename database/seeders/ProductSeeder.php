<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Vanjaram', 'rate' => 800],
            ['name' => 'Nethili', 'rate' => 200],
            ['name' => 'Sankara', 'rate' => 300],
            ['name' => 'Mathi', 'rate' => 250],
            ['name' => 'Kola', 'rate' => 400],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
