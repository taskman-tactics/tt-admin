<?php

use App\Filament\Resources\Regions\Pages\CreateRegion;
use App\Filament\Resources\Regions\Pages\EditRegion;
use App\Filament\Resources\Regions\Pages\ListRegions;
use App\Models\Admin;
use App\Models\Region;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists regions', function () {
    $regions = Region::factory()->count(3)->create();

    livewire(ListRegions::class)
        ->assertOk()
        ->assertCanSeeTableRecords($regions);
});

it('creates a region', function () {
    livewire(CreateRegion::class)
        ->fillForm([
            'name' => 'Misthalin',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseHas(Region::class, [
        'name' => 'Misthalin',
    ]);
});

it('updates a region', function () {
    $region = Region::factory()->create();

    livewire(EditRegion::class, [
        'record' => $region->id,
    ])
        ->fillForm([
            'name' => 'Kandarin',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    assertDatabaseHas(Region::class, [
        'id' => $region->id,
        'name' => 'Kandarin',
    ]);
});

it('deletes a region', function () {
    $region = Region::factory()->create();

    livewire(EditRegion::class, [
        'record' => $region->id,
    ])
        ->callAction(DeleteAction::class)
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseMissing(Region::class, [
        'id' => $region->id,
    ]);
});
