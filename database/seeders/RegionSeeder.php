<?php

namespace Database\Seeders;

use App\Models\Region;
use Database\Seeders\OsrsData\OsrsContent;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder {
    /**
     * Seed OSRS regions used to group territories.
     */
    public function run(): void {
        foreach (OsrsContent::regionNames() as $name) {
            Region::query()->firstOrCreate(['name' => $name]);
        }
    }
}
