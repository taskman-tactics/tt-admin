<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TerritoryResource;
use App\Models\Territory;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TerritoryController extends Controller {
    /**
     * List territories.
     */
    public function index(): AnonymousResourceCollection {
        return TerritoryResource::collection(Territory::query()->orderBy('name')->get());
    }
}
