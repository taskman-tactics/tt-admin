<?php

namespace Database\Factories;

use App\Enums\DropTable;
use App\Models\Activity;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'activity_id' => Activity::factory(),
            'name' => fake()->unique()->words(3, true),
            'drop_table' => DropTable::Main,
            'drop_rate' => '0.010000000',
            'attack_roll' => '1-10',
        ];
    }
}
