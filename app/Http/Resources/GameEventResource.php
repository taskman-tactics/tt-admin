<?php

namespace App\Http\Resources;

use App\Models\Team;
use App\Models\Territory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class GameEventResource extends JsonApiResource {
    /**
     * Only the team, territory and previous team snapshots are public, reduced to the same
     * attributes their own public resources expose.
     *
     * @return array<string, mixed>
     */
    public function toAttributes(Request $request): array {
        return [
            'event' => $this->resource->event,
            'payload' => [
                'team' => $this->publicSnapshot(Team::class, TeamResource::class, 'team', $request),
                'territory' => $this->publicSnapshot(Territory::class, TerritoryResource::class, 'territory', $request),
                'previousTeam' => $this->publicSnapshot(Team::class, TeamResource::class, 'previousTeam', $request),
            ],
            'created_at' => $this->resource->created_at,
        ];
    }

    /**
     * @param  class-string<Model>  $modelClass
     * @param  class-string<JsonApiResource>  $resourceClass
     * @return array<string, mixed>|null
     */
    private function publicSnapshot(string $modelClass, string $resourceClass, string $key, Request $request): ?array {
        $snapshot = data_get($this->resource->payload, $key);

        if (! is_array($snapshot) || ! isset($snapshot['id'])) {
            return null;
        }

        $model = (new $modelClass)->newFromBuilder($snapshot);
        $attributes = (new $resourceClass($model))->toAttributes($request);

        return [
            'id' => (string) $model->getKey(),
            ...(array_is_list($attributes) ? $model->only($attributes) : $attributes),
        ];
    }
}
