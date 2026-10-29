<?php

use App\Enums\DropTable;
use App\Enums\TaskStrategy;
use App\Models\Activity;
use App\Models\Region;
use App\Models\Task;
use App\Models\Territory;
use Database\Seeders\ActivitySeeder;
use Database\Seeders\RegionSeeder;
use Database\Seeders\TaskSeeder;
use Database\Seeders\TerritorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('seeds OSRS regions, territories, activities, and tasks from the catalogue', function () {
    $this->seed([
        RegionSeeder::class,
        TerritorySeeder::class,
        ActivitySeeder::class,
        TaskSeeder::class,
    ]);

    expect(Region::query()->count())->toBe(5)
        ->and(Territory::query()->count())->toBe(17)
        ->and(Activity::query()->count())->toBe(52)
        ->and(Task::query()->count())->toBe(174);

    $barrows = Territory::query()->where('name', 'Barrows')->first();

    expect($barrows)->not->toBeNull()
        ->and($barrows->region->name)->toBe('Morytania')
        ->and($barrows->base_hitpoints)->toBe(8)
        ->and($barrows->max_hitpoints)->toBe(12);

    $activity = Activity::query()
        ->where('territory_id', $barrows->id)
        ->where('name', 'Barrows')
        ->first();

    expect($activity)->not->toBeNull()
        ->and($activity->kph)->toBe(20.0);

    $weapon = Task::query()
        ->where('activity_id', $activity->id)
        ->where('name', 'Dharoks Weapon')
        ->first();

    expect($weapon)->not->toBeNull()
        ->and($weapon->drop_table)->toBe(DropTable::Tertiary)
        ->and($weapon->attack_roll)->toBe('1d20')
        ->and($weapon->strategy)->toBe(TaskStrategy::Regular)
        ->and($weapon->drop_rate_numerator)->toBe(7)
        ->and((float) $weapon->drop_rate_denominator)->toBe(2448.0);

    $scurrius = Task::query()->where('name', 'Scurrius Spine')->first();

    expect($scurrius)->not->toBeNull()
        ->and($scurrius->strategy)->toBe(TaskStrategy::MachineGun)
        ->and($scurrius->attack_roll)->toBe('1d2-1');
});

it('is idempotent when re-run', function () {
    $this->seed([
        RegionSeeder::class,
        TerritorySeeder::class,
        ActivitySeeder::class,
        TaskSeeder::class,
    ]);

    $regionCount = Region::query()->count();
    $territoryCount = Territory::query()->count();
    $activityCount = Activity::query()->count();
    $taskCount = Task::query()->count();

    $this->seed([
        RegionSeeder::class,
        TerritorySeeder::class,
        ActivitySeeder::class,
        TaskSeeder::class,
    ]);

    expect(Region::query()->count())->toBe($regionCount)
        ->and(Territory::query()->count())->toBe($territoryCount)
        ->and(Activity::query()->count())->toBe($activityCount)
        ->and(Task::query()->count())->toBe($taskCount);
});
