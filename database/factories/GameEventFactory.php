<?php

namespace Database\Factories;

use App\Models\GameEvent;
use App\Models\Team;
use App\Models\Territory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameEvent>
 */
class GameEventFactory extends Factory {
    /**
     * @return array<string, mixed>
     */
    public function definition(): array {
        return [
            'event' => fake()->randomElement([
                'App\\Game\\Events\\SubmissionCreated',
                'App\\Game\\Events\\SubmissionApproved',
                'App\\Game\\Events\\SubmissionRejected',
                'App\\Game\\Events\\AttackFailed',
                'App\\Game\\Events\\TerritoryCaptured',
                'App\\Game\\Events\\PointsAwarded',
            ]),
            'payload' => [
                'example' => true,
            ],
            'created_at' => now(),
        ];
    }

    /**
     * A territory capture with full model snapshots, as persisted by the game bot.
     */
    public function territoryCaptured(Team $team, Territory $territory, ?Team $previousTeam = null): static {
        return $this->state(fn (): array => [
            'event' => GameEvent::TERRITORY_CAPTURED,
            'payload' => [
                'territory' => $territory->toArray(),
                'team' => $team->toArray(),
                'defenceBefore' => 5,
                'pointsAwarded' => 25,
                'previousTeam' => $previousTeam?->toArray(),
            ],
        ]);
    }
}
