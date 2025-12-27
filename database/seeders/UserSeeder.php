<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'KOL Mary',
            'email' => 'kol1@example.com',
            'password' => 'kolpassword',
            'user_type' => 'kol',
            'account_status' => 'active',
        ]);

        User::create([
            'name' => 'John Doe',
            'email' => 'talent1@example.com',
            'password' => 'talentpassword',
            'user_type' => 'talent',
            'account_status' => 'active',
        ]);

        User::create([
            'name' => 'Userally Dome',
            'email' => 'user1@example.com',
            'password' => 'userpassword',
            'user_type' => 'none',
            'account_status' => 'inactive',
        ]);
    }
}
