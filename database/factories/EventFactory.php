<?php

namespace Database\Factories;

use App\Enums\EventStatus;
use App\Enums\EventType;
use App\Models\Event;
use App\Models\Player;
use App\Models\Task;
use App\Models\Team;
use App\Models\Territory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return $this->pendingAttackAttributes();
    }

    public function pendingAttack(): static
    {
        return $this->state(fn (array $attributes): array => $this->pendingAttackAttributes());
    }

    public function pendingCapture(): static
    {
        return $this->state(function (array $attributes): array {
            $territory = Territory::factory()->create([
                'base_hitpoints' => 100,
                'max_hitpoints' => 100,
                'current_hitpoints' => 0,
            ]);
            $player = Player::factory()->contestant()->create();

            return [
                'status' => EventStatus::Pending,
                'type' => EventType::Capture,
                'details' => [],
                'actor_type' => Player::class,
                'actor_id' => $player->id,
                'target_type' => Territory::class,
                'target_id' => $territory->id,
                'task_id' => null,
                'approver_id' => null,
            ];
        });
    }

    public function completePoints(): static
    {
        return $this->state(function (array $attributes): array {
            $team = Team::factory()->create();

            return [
                'status' => EventStatus::Complete,
                'type' => EventType::Points,
                'details' => [
                    'delta' => 5,
                    'reason' => 'Week one',
                ],
                'actor_type' => Team::class,
                'actor_id' => $team->id,
                'target_type' => Team::class,
                'target_id' => $team->id,
                'task_id' => null,
                'approver_id' => null,
            ];
        });
    }

    /**
     * @return array<string, mixed>
     */
    private function pendingAttackAttributes(): array
    {
        $task = Task::factory()->create();
        $player = Player::factory()->contestant()->create();

        return [
            'status' => EventStatus::Pending,
            'type' => EventType::Attack,
            'details' => [],
            'actor_type' => Player::class,
            'actor_id' => $player->id,
            'target_type' => Territory::class,
            'target_id' => $task->activity->territory_id,
            'task_id' => $task->id,
            'approver_id' => null,
        ];
    }
}
