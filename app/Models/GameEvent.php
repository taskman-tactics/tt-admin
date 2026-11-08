<?php

namespace App\Models;

use Database\Factories\GameEventFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameEvent extends Model {
    /** @use HasFactory<GameEventFactory> */
    use HasFactory;

    public const UPDATED_AT = null;

    /**
     * Event name persisted by the game bot when a team captures a territory.
     */
    public const TERRITORY_CAPTURED = 'App\\Game\\Events\\TerritoryCaptured';

    /**
     * @return array<string, string>
     */
    protected function casts(): array {
        return [
            'payload' => 'array',
        ];
    }

    /**
     * @param  Builder<GameEvent>  $query
     */
    #[Scope]
    protected function territoryCaptured(Builder $query): void {
        $query->where('event', self::TERRITORY_CAPTURED);
    }
}
