<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'kol_id' => 1,
            'product_name' => 'Earphone Jack Iphone',
            'price' => 120000,
            'category' => 'Gadgets',
            'status' => 'available',
        ]);

    }
}
