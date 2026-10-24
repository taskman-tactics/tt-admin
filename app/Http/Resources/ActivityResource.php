<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class ActivityResource extends JsonApiResource {
    /**
     * The resource's attributes.
     *
     * @var list<string>
     */
    public $attributes = [
        'name',
        'kph',
        'notes',
        'created_at',
        'updated_at',
    ];

    /**
     * The resource's relationships.
     *
     * @var list<string>
     */
    public $relationships = [
        'territory',
        'tasks',
    ];
}
