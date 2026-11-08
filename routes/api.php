<?php

use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\GameEventController;
use App\Http\Controllers\Api\PlayerController;
use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\ReinforcementController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\TerritoryController;
use Illuminate\Support\Facades\Route;

Route::apiResources([
    'regions' => RegionController::class,
    'territories' => TerritoryController::class,
    'activities' => ActivityController::class,
    'tasks' => TaskController::class,
    'teams' => TeamController::class,
    'players' => PlayerController::class,
    'reinforcements' => ReinforcementController::class,
    'game-events' => GameEventController::class,
], ['only' => ['index']]);
