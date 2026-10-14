<?php

namespace Database\Factories;

use App\Enums\PlayerType;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Player>
 */
class PlayerFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'team_id' => Team::factory(),
            'name' => fake()->name(),
            'type' => PlayerType::Contestant,
            'discord_id' => fake()->unique()->numerify('##################'),
        ];
    }

    public function contestant(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => PlayerType::Contestant,
        ]);
    }

    public function tasker(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => PlayerType::Tasker,
        ]);
    }
}
