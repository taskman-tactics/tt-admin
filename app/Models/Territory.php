<?php

namespace App\Models;

use Database\Factories\TerritoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $region_id
 * @property string $name
 * @property string $slug
 * @property int $base_hitpoints
 * @property int $max_hitpoints
 * @property int $current_hitpoints
 * @property int|null $captured_by_team_id
 * @property Carbon|null $captured_at
 */
#[Fillable([
    'region_id',
    'name',
    'slug',
    'base_hitpoints',
    'max_hitpoints',
    'current_hitpoints',
    'captured_by_team_id',
    'captured_at',
])]
class Territory extends Model
{
    /** @use HasFactory<TerritoryFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (Territory $territory): void {
            if (blank($territory->slug) && filled($territory->name)) {
                $territory->slug = Str::slug($territory->name);
            }

            if ($territory->current_hitpoints === null) {
                $territory->current_hitpoints = $territory->base_hitpoints;
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'base_hitpoints' => 'integer',
            'max_hitpoints' => 'integer',
            'current_hitpoints' => 'integer',
            'captured_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Region, $this>
     */
    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * @return BelongsTo<Team, $this>
     */
    public function capturedBy(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'captured_by_team_id');
    }

    /**
     * @return HasMany<Activity, $this>
     */
    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    /**
     * @return MorphMany<Event, $this>
     */
    public function events(): MorphMany
    {
        return $this->morphMany(Event::class, 'target');
    }
}
