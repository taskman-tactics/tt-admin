<?php

use App\Enums\DropTable;
use App\Enums\TaskStrategy;
use App\Filament\Resources\Regions\RegionResource;
use App\Filament\Resources\Territories\Export\TerritoryMtsExporter;
use App\Filament\Resources\Territories\Pages\CreateTerritory;
use App\Filament\Resources\Territories\Pages\EditTerritory;
use App\Filament\Resources\Territories\Pages\ListTerritories;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\Region;
use App\Models\Task;
use App\Models\Team;
use App\Models\Territory;
use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists territories', function () {
    $territories = Territory::factory()->count(3)->create();

    livewire(ListTerritories::class)
        ->assertOk()
        ->assertCanSeeTableRecords($territories)
        ->assertTableColumnExists('discord_channel_id')
        ->assertTableColumnExists('adjacent_territories_count');
});

it('links the region column to the region edit page', function () {
    $territory = Territory::factory()->create();
    $regionUrl = RegionResource::getUrl('edit', ['record' => $territory->region]);

    livewire(ListTerritories::class)
        ->assertOk()
        ->assertSee($regionUrl, escape: false);
});

it('includes the region in edit breadcrumbs', function () {
    $territory = Territory::factory()->create();
    $region = $territory->region;
    $regionUrl = RegionResource::getUrl('edit', ['record' => $region]);

    $component = livewire(EditTerritory::class, [
        'record' => $territory->id,
    ]);

    $component->assertOk();

    $breadcrumbs = $component->instance()->getBreadcrumbs();

    expect($breadcrumbs)->toHaveKey($regionUrl)
        ->and($breadcrumbs[$regionUrl])->toBe($region->name);
});

it('creates a territory', function () {
    $region = Region::factory()->create();

    livewire(CreateTerritory::class)
        ->fillForm([
            'region_id' => $region->id,
            'name' => 'Varrock',
            'slug' => 'varrock',
            'discord_channel_id' => '123456789012345678',
            'base_hitpoints' => 100,
            'max_hitpoints' => 200,
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseHas(Territory::class, [
        'region_id' => $region->id,
        'name' => 'Varrock',
        'slug' => 'varrock',
        'discord_channel_id' => '123456789012345678',
        'base_hitpoints' => 100,
        'max_hitpoints' => 200,
        'current_hitpoints' => 100,
    ]);
});

it('updates a territory', function () {
    $territory = Territory::factory()->create();

    livewire(EditTerritory::class, [
        'record' => $territory->id,
    ])
        ->fillForm([
            'name' => 'Lumbridge',
            'discord_channel_id' => '987654321098765432',
            'base_hitpoints' => 50,
            'max_hitpoints' => 80,
            'current_hitpoints' => 40,
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    assertDatabaseHas(Territory::class, [
        'id' => $territory->id,
        'name' => 'Lumbridge',
        'slug' => $territory->slug,
        'discord_channel_id' => '987654321098765432',
        'base_hitpoints' => 50,
        'max_hitpoints' => 80,
        'current_hitpoints' => 40,
    ]);
});

it('deletes a territory', function () {
    $territory = Territory::factory()->create();

    livewire(EditTerritory::class, [
        'record' => $territory->id,
    ])
        ->callAction(DeleteAction::class)
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseMissing(Territory::class, [
        'id' => $territory->id,
    ]);
});

it('sets captured_at to now when the holder team changes', function () {
    $this->freezeTime();

    $team = Team::factory()->create();
    $territory = Territory::factory()->create([
        'captured_by_team_id' => null,
        'captured_at' => null,
    ]);

    livewire(EditTerritory::class, [
        'record' => $territory->id,
    ])
        ->fillForm([
            'captured_by_team_id' => $team->id,
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $territory->refresh();

    expect($territory->captured_by_team_id)->toBe($team->id)
        ->and($territory->captured_at?->equalTo(now()->startOfMinute()))->toBeTrue();
});

it('clears captured_at when the holder team is cleared', function () {
    $team = Team::factory()->create();
    $territory = Territory::factory()->create([
        'captured_by_team_id' => $team->id,
        'captured_at' => Carbon::parse('2026-01-15 12:00:00'),
    ]);

    livewire(EditTerritory::class, [
        'record' => $territory->id,
    ])
        ->fillForm([
            'captured_by_team_id' => null,
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    assertDatabaseHas(Territory::class, [
        'id' => $territory->id,
        'captured_by_team_id' => null,
        'captured_at' => null,
    ]);
});

it('exports a territory as an mts download', function () {
    $territory = Territory::factory()->create([
        'name' => 'Paddewwa',
        'slug' => 'paddewwa',
        'base_hitpoints' => 6,
        'max_hitpoints' => 12,
    ]);

    $activity = Activity::factory()->create([
        'territory_id' => $territory->id,
        'name' => 'Scurrius',
        'kph' => 60,
    ]);

    Task::factory()->create([
        'activity_id' => $activity->id,
        'name' => 'Scurrius Spine',
        'strategy' => TaskStrategy::MachineGun,
        'drop_table' => DropTable::Tertiary,
        'drop_rate_numerator' => 1,
        'drop_rate_denominator' => 33,
        'attack_roll' => '1d2-1',
    ]);

    $expected = TerritoryMtsExporter::toMts($territory->fresh());

    livewire(ListTerritories::class)
        ->callAction(TestAction::make('export')->table($territory))
        ->assertFileDownloaded('paddewwa.mts', $expected);
});

it('bulk exports selected territories as a zip download', function () {
    $territories = Territory::factory()->count(2)->create();

    foreach ($territories as $territory) {
        $activity = Activity::factory()->create([
            'territory_id' => $territory->id,
            'name' => 'Boss',
            'kph' => 10,
        ]);

        Task::factory()->create([
            'activity_id' => $activity->id,
            'name' => 'Loot',
            'drop_rate_numerator' => 1,
            'drop_rate_denominator' => 100,
            'attack_roll' => '1d6',
        ]);
    }

    livewire(ListTerritories::class)
        ->selectTableRecords($territories)
        ->callAction(TestAction::make('export')->table()->bulk())
        ->assertFileDownloaded('territories.zip');
});
