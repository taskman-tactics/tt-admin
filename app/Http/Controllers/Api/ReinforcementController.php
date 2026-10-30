<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReinforcementResource;
use App\Models\Reinforcement;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReinforcementController extends Controller {
    /**
     * List reinforcements.
     */
    public function index(): AnonymousResourceCollection {
        return ReinforcementResource::collection(
            Reinforcement::query()->orderByDesc('id')->get(),
        );
    }
}
