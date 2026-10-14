<?php

namespace Database\Factories;

use App\Models\Region;
use App\Models\Territory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Territory>
 */
class TerritoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);
        $baseHitpoints = fake()->numberBetween(100, 500);

        return [
            'region_id' => Region::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'base_hitpoints' => $baseHitpoints,
            'max_hitpoints' => $baseHitpoints + fake()->numberBetween(0, 300),
            'captured_by_team_id' => null,
            'captured_at' => null,
        ];
    }

    public function depleted(): static
    {
        return $this->state(fn (array $attributes): array => [
            'current_hitpoints' => 0,
        ]);
    }
}
