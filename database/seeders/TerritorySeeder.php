<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\Territory;
use Database\Seeders\OsrsData\OsrsContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TerritorySeeder extends Seeder {
    /**
     * Seed OSRS territories under their regions.
     */
    public function run(): void {
        foreach (OsrsContent::catalogue() as $regionName => $regionData) {
            $region = Region::query()->where('name', $regionName)->firstOrFail();

            foreach ($regionData['territories'] as $territoryName => $territory) {
                Territory::query()->updateOrCreate(
                    ['name' => $territoryName],
                    [
                        'region_id' => $region->id,
                        'slug' => Str::slug($territoryName),
                        'base_hitpoints' => $territory['base_hitpoints'],
                        'max_hitpoints' => $territory['max_hitpoints'],
                        'current_hitpoints' => $territory['base_hitpoints'],
                    ],
                );
            }
        }
    }
}
