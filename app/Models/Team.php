<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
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
}
