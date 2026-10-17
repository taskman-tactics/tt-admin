<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        Admin::query()->updateOrCreate(
            ['email' => 'admin@taskman-tactics.win'],
            [
                'name' => 'Admin',
                'password' => 'password123',
                'email_verified_at' => now(),
            ],
        );
    }
}
