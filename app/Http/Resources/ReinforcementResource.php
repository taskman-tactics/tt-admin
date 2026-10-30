<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class ReinforcementResource extends JsonApiResource {
    /**
     * The resource's attributes.
     *
     * @var list<string>
     */
    public $attributes = [
        'status',
        'size',
        'troops',
        'arrives_at',
        'created_at',
        'updated_at',
    ];

    /**
     * The resource's relationships.
     *
     * @var list<string>
     */
    public $relationships = [
        'team',
        'territory',
        'dispatchedBy',
    ];
}
