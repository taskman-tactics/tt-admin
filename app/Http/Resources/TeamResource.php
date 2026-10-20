<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class TeamResource extends JsonApiResource {
    /**
     * The resource's attributes.
     *
     * @var list<string>
     */
    public $attributes = [
        'name',
        'color',
        'discord_role_id',
        'points',
        'created_at',
        'updated_at',
    ];

    /**
     * The resource's relationships.
     *
     * @var list<string>
     */
    public $relationships = [
        'players',
    ];
}
