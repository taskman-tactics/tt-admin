<?php

namespace App\Models;

use App\Enums\PlayerRank;
use App\Enums\PlayerType;
use Database\Factories\TeamFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Team extends Model {
    /** @use HasFactory<TeamFactory> */
    use HasFactory;

    /**
     * @return HasMany<Player, $this>
     */
    public function players(): HasMany {
        return $this->hasMany(Player::class);
    }

    /**
     * @return HasOne<Player, $this>
     */
    public function captain(): HasOne {
        return $this->hasOne(Player::class)
            ->where('rank', PlayerRank::Captain);
    }

    /**
     * @return HasOne<Player, $this>
     */
    public function lieutenant(): HasOne {
        return $this->hasOne(Player::class)
            ->where('rank', PlayerRank::Lieutenant);
    }

    /**
     * @return HasMany<Player, $this>
     */
    public function soldiers(): HasMany {
        return $this->players()
            ->where('rank', PlayerRank::Soldier);
    }

    /**
     * @return HasMany<Player, $this>
     */
    public function taskers(): HasMany {
        return $this->players()
            ->where('type', PlayerType::Tasker);
    }

    /**
     * @return HasMany<Player, $this>
     */
    public function contestants(): HasMany {
        return $this->players()
            ->where('type', PlayerType::Contestant);
    }

    /**
     * @return HasMany<Territory, $this>
     */
    public function heldTerritories(): HasMany {
        return $this->hasMany(Territory::class, 'captured_by_team_id');
    }
}
