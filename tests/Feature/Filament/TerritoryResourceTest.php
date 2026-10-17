<?php

use App\Filament\Resources\Territories\Pages\CreateTerritory;
use App\Filament\Resources\Territories\Pages\EditTerritory;
use App\Filament\Resources\Territories\Pages\ListTerritories;
use App\Models\Admin;
use App\Models\Region;
use App\Models\Territory;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
