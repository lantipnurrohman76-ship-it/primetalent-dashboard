<?php

namespace Database\Seeders;

use App\Models\Connection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConnectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Connection::create([
            'kol_id' => 1,
            'talent_id' => 2,
            'status' => 'connected',
        ]);

        Connection::create([
            'kol_id' => 1,
            'talent_id' => 3,
            'status' => 'none',
        ]);
    }
}
