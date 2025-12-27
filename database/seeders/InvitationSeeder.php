<?php

namespace Database\Seeders;

use App\Models\Invitation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InvitationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Invitation::create([
            'kol_id' => 1,
            'talent_user_id' => 2,
            'invited_email' => 'talent1@example.com',
            'invited_token' => 'afiliatetoken1',
            'status' => 'accepted',
        ]);

        Invitation::create([
            'kol_id' => 1,
            'talent_user_id' => 3,
            'invited_email' => 'user1@example.com',
            'invited_token' => 'afiliatetoken2',
            'status' => 'pending',
        ]);
    }
}
