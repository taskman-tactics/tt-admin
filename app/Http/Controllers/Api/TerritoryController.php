<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TerritoryResource;
use App\Models\Territory;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TerritoryController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection {
        return TerritoryResource::collection(Territory::query()->orderBy('name')->get());
    }
}
