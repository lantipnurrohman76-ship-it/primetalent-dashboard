<?php

namespace Database\Seeders;

use App\Models\PerformanceReport;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PerformanceReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PerformanceReport::create([
            'kol_id' => 1,
            'talent_id' => 2,
            'product_id' => 1,
            'clicks' => 100,
            'commission' => 250000.00,
            'report_date' => '2023-11-25',
        ]);
    }
}
