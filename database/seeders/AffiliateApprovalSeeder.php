<?php

namespace Database\Seeders;

use App\Models\AffiliateApproval;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AffiliateApprovalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AffiliateApproval::create([
            'talent_id' => 2,
            'kol_id' => 1,
            'product_id' => 1,
            'status' => 'pending',
        ]);
    }
}
