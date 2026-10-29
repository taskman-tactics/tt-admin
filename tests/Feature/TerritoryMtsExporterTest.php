<?php

use App\Enums\DropTable;
use App\Enums\TaskStrategy;
use App\Filament\Resources\Territories\Export\TerritoryMtsExporter;
use App\Models\Activity;
use App\Models\Task;
use App\Models\Territory;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('exports a territory as tooling-compatible mts', function () {
    $territory = Territory::factory()->create([
        'name' => 'Gravewater',
        'slug' => 'gravewater',
        'base_hitpoints' => 8,
        'max_hitpoints' => 12,
    ]);

    $activity = Activity::factory()->create([
        'territory_id' => $territory->id,
        'name' => 'Araxxor',
        'kph' => 38.5,
    ]);

    Task::factory()->create([
        'activity_id' => $activity->id,
        'name' => 'Araxyte Fang',
        'strategy' => TaskStrategy::Regular,
        'drop_table' => DropTable::Main,
        'drop_rate_numerator' => 1,
        'drop_rate_denominator' => 600,
        'attack_roll' => '2d6',
    ]);

    Task::factory()->create([
        'activity_id' => $activity->id,
        'name' => 'Scurrius Spine',
        'strategy' => TaskStrategy::MachineGun,
        'drop_table' => DropTable::Tertiary,
        'drop_rate_numerator' => 1,
        'drop_rate_denominator' => 33.0,
        'attack_roll' => '1d2-1',
    ]);

    $mts = TerritoryMtsExporter::toMts($territory->fresh());

    expect(TerritoryMtsExporter::filename($territory))->toBe('gravewater.mts')
        ->and($mts)->toContain("import type { Territory } from '@t/_all.mjs';")
        ->and($mts)->toContain("name: 'Gravewater',")
        ->and($mts)->toContain('baseDefence: 8,')
        ->and($mts)->toContain('maxDefence: 12,')
        ->and($mts)->toContain('araxxor: {')
        ->and($mts)->toContain('kph: 38.5,')
        ->and($mts)->toContain('araxyteFang: {')
        ->and($mts)->toContain('dropRate: 1 / 600,')
        ->and($mts)->toContain("attacks: ['2d6'],")
        ->and($mts)->toContain("table: 'main',")
        ->and($mts)->not->toContain("strategy: 'normal'")
        ->and($mts)->toContain('scurriusSpine: {')
        ->and($mts)->toContain("strategy: 'machine-gun',")
        ->and($mts)->toContain("table: 'tertiary',")
        ->and($mts)->toContain('} as Territory satisfies Territory;');
});

it('escapes quotes in string values', function () {
    $territory = Territory::factory()->create([
        'name' => "O'Brien",
        'slug' => 'obrien',
        'base_hitpoints' => 1,
        'max_hitpoints' => 2,
    ]);

    $activity = Activity::factory()->create([
        'territory_id' => $territory->id,
        'name' => 'Boss',
        'kph' => 1,
    ]);

    Task::factory()->create([
        'activity_id' => $activity->id,
        'name' => 'Item',
        'attack_roll' => "1d6+'",
    ]);

    $mts = TerritoryMtsExporter::toMts($territory->fresh());

    expect($mts)->toContain("name: 'O\\'Brien',")
        ->and($mts)->toContain("attacks: ['1d6+\\''],");
});
