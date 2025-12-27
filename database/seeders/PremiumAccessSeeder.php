<?php

namespace Database\Seeders;

use App\Models\PremiumAccess;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PremiumAccessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PremiumAccess::create([
            'kol_id' => 1,
            'talent_id' => 2,
            'status' => 'none',
        ]);

        PremiumAccess::create([
            'kol_id' => 1,
            'talent_id' => 3,
            'status' => 'none',
        ]);
    }
}
