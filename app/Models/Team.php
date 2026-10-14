<?php

namespace App\Models;

use Database\Factories\TeamFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property int $id
 * @property string $name
 * @property string $discord_role_id
 * @property int $points
 */
#[Fillable(['name', 'discord_role_id', 'points'])]
class Team extends Model
{
    /** @use HasFactory<TeamFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'points' => 0,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'points' => 'integer',
        ];
    }

    /**
     * @return HasMany<Player, $this>
     */
    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    /**
     * @return HasMany<Territory, $this>
     */
    public function heldTerritories(): HasMany
    {
        return $this->hasMany(Territory::class, 'captured_by_team_id');
    }

    /**
     * @return MorphMany<Event, $this>
     */
    public function actedEvents(): MorphMany
    {
        return $this->morphMany(Event::class, 'actor');
    }

    /**
     * @return MorphMany<Event, $this>
     */
    public function targetedEvents(): MorphMany
    {
        return $this->morphMany(Event::class, 'target');
    }
}
