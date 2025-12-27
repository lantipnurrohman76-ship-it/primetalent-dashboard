<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       // Seeder Admin
        $this->call([
            UserSeeder::class,
            ConnectionSeeder::class,
            PremiumAccessSeeder::class,
            InvitationSeeder::class,
            ProductSeeder::class,
            RecommendationSeeder::class,
            ProductRestrictionSeeder::class,
            AffiliateApprovalSeeder::class,
            PerformanceReportSeeder::class,
        ]);
    }
}
