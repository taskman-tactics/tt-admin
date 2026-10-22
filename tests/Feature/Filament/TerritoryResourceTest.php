<?php

use App\Filament\Resources\Territories\Pages\CreateTerritory;
use App\Filament\Resources\Territories\Pages\EditTerritory;
use App\Filament\Resources\Territories\Pages\ListTerritories;
use App\Models\Admin;
use App\Models\Region;
use App\Models\Team;
use App\Models\Territory;
use Filament\Actions\DeleteAction;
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
        ->assertCanSeeTableRecords($territories);
});

it('creates a territory', function () {
    $region = Region::factory()->create();

    livewire(CreateTerritory::class)
        ->fillForm([
            'region_id' => $region->id,
            'name' => 'Varrock',
            'slug' => 'varrock',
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
