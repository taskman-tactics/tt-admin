<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;
use Illuminate\Support\Facades\Storage;

class TeamResource extends JsonApiResource {
    /**
     * The resource's relationships.
     *
     * @var list<string>
     */
    public $relationships = [
        'players',
    ];

    /**
     * @return array<string, mixed>
     */
    public function toAttributes(Request $request): array {
        return [
            'name' => $this->resource->name,
            'color' => $this->resource->color,
            'icon_url' => $this->resource->icon_public_url,
            'avatar_url' => $this->resource->avatar_public_url,
            'discord_role_id' => $this->resource->discord_role_id,
            'points' => $this->resource->points,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
