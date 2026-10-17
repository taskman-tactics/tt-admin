<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $name = 'Admin';

        Admin::query()->updateOrCreate(
            ['email' => 'admin@taskman-tactics.win'],
            [
                'name' => $name,
                'avatar_url' => 'https://ui-avatars.com/api/?name='.urlencode($name).'&background=0D8ABC&color=fff',
                'discord_user_id' => '987654321098765432',
                'password' => 'password123',
                'email_verified_at' => now(),
            ],
        );
    }
}
