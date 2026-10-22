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
            'name' => $this->name,
            'color' => $this->color,
            'icon_url' => $this->imageUrl($this->resource->icon_url),
            'avatar_url' => $this->imageUrl($this->resource->avatar_url),
            'discord_role_id' => $this->discord_role_id,
            'points' => $this->points,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    private function imageUrl(?string $path): ?string {
        if (blank($path)) {
            return null;
        }

        return Storage::disk('images')->url($path);
    }
}
