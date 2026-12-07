<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop Gaming',
            'price' => 15000000,
            'stock' => 5,
        ]);

        Product::create([
            'name' => 'Mouse Wireless',
            'price' => 250000,
            'stock' => 20,
        ]);
    }
}