<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop',
            'description' => "Laptop",
            'sku' => 'LAP001',
            'price' => 50000,
            'stock_quantity' => 10,
            'status' => 'active',
        ]);

        Product::create([
            'name' => 'Keyboard',
            'description' => "Keyboard",

            'sku' => 'KEY001',
            'price' => 1500,
            'stock_quantity' => 20,
            'status' => 'active',
        ]);
    }
}