<?php

namespace Database\Seeders;

use App\Models\ProductRestriction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductRestrictionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProductRestriction::create([
            'kol_id' => 1,
            'product_id' => 1,
            'is_allowed' => 'allowed',
        ]);
    }
}
