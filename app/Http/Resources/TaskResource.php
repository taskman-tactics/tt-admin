<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class TaskResource extends JsonApiResource {
    /**
     * The resource's relationships.
     *
     * @var list<string>
     */
    public $relationships = [
        'activity',
    ];

    /**
     * @return array<string, mixed>
     */
    public function toAttributes(Request $request): array {
        return [
            'name' => $this->name,
            'drop_table' => $this->drop_table,
            'drop_rate_numerator' => $this->drop_rate_numerator,
            'drop_rate_denominator' => $this->drop_rate_denominator,
            'drop_rate' => fn () => $this->drop_rate,
            'strategy' => $this->strategy,
            'attack_roll' => $this->attack_roll,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
