<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Task;
use App\Models\Territory;
use Database\Seeders\OsrsData\OsrsContent;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder {
    /**
     * Seed OSRS tasks under their activities.
     */
    public function run(): void {
        foreach (OsrsContent::catalogue() as $regionData) {
            foreach ($regionData['territories'] as $territoryName => $territory) {
                $territoryModel = Territory::query()->where('name', $territoryName)->firstOrFail();

                foreach ($territory['activities'] as $activityName => $activity) {
                    $activityModel = Activity::query()
                        ->where('territory_id', $territoryModel->id)
                        ->where('name', $activityName)
                        ->firstOrFail();

                    foreach ($activity['tasks'] as $taskName => $task) {
                        Task::query()->updateOrCreate(
                            [
                                'activity_id' => $activityModel->id,
                                'name' => $taskName,
                            ],
                            [
                                'drop_table' => OsrsContent::dropTable($task['drop_table']),
                                'drop_rate_numerator' => $task['drop_rate_numerator'],
                                'drop_rate_denominator' => $task['drop_rate_denominator'],
                                'attack_roll' => $task['attack_roll'],
                                'strategy' => OsrsContent::strategy($task['strategy']),
                            ],
                        );
                    }
                }
            }
        }
    }
}
