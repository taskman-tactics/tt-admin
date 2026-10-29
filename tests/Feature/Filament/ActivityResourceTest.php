<?php

use App\Filament\Resources\Activities\Pages\CreateActivity;
use App\Filament\Resources\Activities\Pages\EditActivity;
use App\Filament\Resources\Activities\Pages\ListActivities;
use App\Filament\Resources\Regions\RegionResource;
use App\Filament\Resources\Territories\TerritoryResource;
use App\Models\Activity;
use App\Models\Admin;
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

it('lists activities', function () {
    $activities = Activity::factory()->count(3)->create();

    livewire(ListActivities::class)
        ->assertOk()
        ->assertCanSeeTableRecords($activities);
});

it('links the territory column to the territory edit page', function () {
    $activity = Activity::factory()->create();
    $territoryUrl = TerritoryResource::getUrl('edit', ['record' => $activity->territory]);

    livewire(ListActivities::class)
        ->assertOk()
        ->assertSee($territoryUrl, escape: false);
});

it('includes ancestors in edit breadcrumbs', function () {
    $activity = Activity::factory()->create();
    $territory = $activity->territory;
    $region = $territory->region;
    $regionUrl = RegionResource::getUrl('edit', ['record' => $region]);
    $territoryUrl = TerritoryResource::getUrl('edit', ['record' => $territory]);

    $component = livewire(EditActivity::class, [
        'record' => $activity->id,
    ]);

    $component->assertOk();

    $breadcrumbs = $component->instance()->getBreadcrumbs();

    expect($breadcrumbs)->toHaveKey($regionUrl)
        ->and($breadcrumbs[$regionUrl])->toBe($region->name)
        ->and($breadcrumbs)->toHaveKey($territoryUrl)
        ->and($breadcrumbs[$territoryUrl])->toBe($territory->name);
});

it('creates an activity', function () {
    $territory = Territory::factory()->create();

    livewire(CreateActivity::class)
        ->fillForm([
            'territory_id' => $territory->id,
            'name' => 'Mining',
            'kph' => 12.5,
            'notes' => 'Bring a pickaxe.',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseHas(Activity::class, [
        'territory_id' => $territory->id,
        'name' => 'Mining',
        'kph' => 12.5,
        'notes' => 'Bring a pickaxe.',
    ]);
});

it('updates an activity', function () {
    $activity = Activity::factory()->create();

    livewire(EditActivity::class, [
        'record' => $activity->id,
    ])
        ->fillForm([
            'name' => 'Woodcutting',
            'kph' => 30.25,
            'notes' => 'Requires hatchet.',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    assertDatabaseHas(Activity::class, [
        'id' => $activity->id,
        'territory_id' => $activity->territory_id,
        'name' => 'Woodcutting',
        'kph' => 30.25,
        'notes' => 'Requires hatchet.',
    ]);
});

it('deletes an activity', function () {
    $activity = Activity::factory()->create();

    livewire(EditActivity::class, [
        'record' => $activity->id,
    ])
        ->callAction(DeleteAction::class)
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseMissing(Activity::class, [
        'id' => $activity->id,
    ]);
});
