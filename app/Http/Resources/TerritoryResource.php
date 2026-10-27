<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class TerritoryResource extends JsonApiResource {
    /**
     * The resource's attributes.
     *
     * @var list<string>
     */
    public $attributes = [
        'name',
        'slug',
        'discord_channel_id',
        'base_hitpoints',
        'max_hitpoints',
        'current_hitpoints',
        'captured_at',
        'created_at',
        'updated_at',
    ];

    /**
     * The resource's relationships.
     *
     * @var list<string>
     */
    public $relationships = [
        'region',
        'capturedBy',
        'activities',
        'adjacentTerritories',
    ];
}
