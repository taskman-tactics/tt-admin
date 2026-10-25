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
        ->assertCanSeeTableRecords($regions)
        ->assertTableColumnExists('discord_section_id');
});

it('creates a region', function () {
    livewire(CreateRegion::class)
        ->fillForm([
            'name' => 'Misthalin',
            'discord_section_id' => '123456789012345678',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseHas(Region::class, [
        'name' => 'Misthalin',
        'discord_section_id' => '123456789012345678',
    ]);
});

it('updates a region', function () {
    $region = Region::factory()->create();

    livewire(EditRegion::class, [
        'record' => $region->id,
    ])
        ->fillForm([
            'name' => 'Kandarin',
            'discord_section_id' => '987654321098765432',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    assertDatabaseHas(Region::class, [
        'id' => $region->id,
        'name' => 'Kandarin',
        'discord_section_id' => '987654321098765432',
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
