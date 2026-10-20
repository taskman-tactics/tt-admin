<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class RegionResource extends JsonApiResource {
    /**
     * The resource's attributes.
     *
     * @var list<string>
     */
    public $attributes = [
        'name',
        'created_at',
        'updated_at',
    ];

    /**
     * The resource's relationships.
     *
     * @var list<string>
     */
    public $relationships = [
        'territories',
    ];
}
