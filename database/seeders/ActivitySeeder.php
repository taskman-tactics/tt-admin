<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Territory;
use Database\Seeders\OsrsData\OsrsContent;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder {
    /**
     * Seed OSRS activities under their territories.
     */
    public function run(): void {
        foreach (OsrsContent::catalogue() as $regionData) {
            foreach ($regionData['territories'] as $territoryName => $territory) {
                $territoryModel = Territory::query()->where('name', $territoryName)->firstOrFail();

                foreach ($territory['activities'] as $activityName => $activity) {
                    Activity::query()->updateOrCreate(
                        [
                            'territory_id' => $territoryModel->id,
                            'name' => $activityName,
                        ],
                        [
                            'kph' => $activity['kph'],
                        ],
                    );
                }
            }
        }
    }
}
