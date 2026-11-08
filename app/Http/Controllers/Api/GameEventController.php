<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameEventResource;
use App\Models\GameEvent;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GameEventController extends Controller {
    /**
     * List territory capture events, newest first.
     */
    public function index(): AnonymousResourceCollection {
        return GameEventResource::collection(
            GameEvent::query()->territoryCaptured()->orderByDesc('id')->get(),
        );
    }
}
