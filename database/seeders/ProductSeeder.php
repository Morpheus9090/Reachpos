<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'category_id' => 1,
            'name' => 'iPhone 16 Pro',
            'cost' => 1300.00,
            'price' => 1600.00,
            'stock' => 50
        ]);
    }
}
