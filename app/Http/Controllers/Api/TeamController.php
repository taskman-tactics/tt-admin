<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TeamResource;
use App\Models\Team;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TeamController extends Controller {
    /**
     * List teams.
     */
    public function index(): AnonymousResourceCollection {
        return TeamResource::collection(Team::query()->orderBy('name')->get());
    }
}
