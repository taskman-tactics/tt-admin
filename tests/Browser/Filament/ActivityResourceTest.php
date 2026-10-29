<?php

use App\Filament\Resources\Activities\ActivityResource;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\Territory;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists activities', function () {
    $activities = Activity::factory()->count(3)->create();

    $page = visit(ActivityResource::getUrl('index'));

    $page->assertSee('New activity');

    foreach ($activities as $activity) {
        $page->assertSee($activity->name);
    }
});

it('creates an activity', function () {
    $territory = Territory::factory()->create();

    $page = visit(ActivityResource::getUrl('create'))
        ->assertSee('Create Activity');

    setFilamentFormState($page, [
        'territory_id' => $territory->id,
        'name' => 'Mining',
        'kph' => 12.5,
    ]);

    $page->click('button.fi-btn.fi-color-primary[type="submit"]')
        ->assertSee('Created');

    assertDatabaseHas(Activity::class, [
        'territory_id' => $territory->id,
        'name' => 'Mining',
        'kph' => 12.5,
    ]);
});

it('updates an activity', function () {
    $activity = Activity::factory()->create([
        'name' => 'Mining',
    ]);

    $page = visit(ActivityResource::getUrl('edit', ['record' => $activity]))
        ->assertSee('Edit Mining');

    setFilamentFormState($page, [
        'name' => 'Woodcutting',
        'kph' => 30.25,
    ]);

    $page->click('Save changes')
        ->assertSee('Saved');

    assertDatabaseHas(Activity::class, [
        'id' => $activity->id,
        'territory_id' => $activity->territory_id,
        'name' => 'Woodcutting',
        'kph' => 30.25,
    ]);
});

it('deletes an activity', function () {
    $activity = Activity::factory()->create([
        'name' => 'Mining',
    ]);

    visit(ActivityResource::getUrl('edit', ['record' => $activity]))
        ->assertSee('Edit Mining')
        ->click('Delete')
        ->click('.fi-modal-footer-actions button[type="submit"]')
        ->assertSee('Deleted');

    assertDatabaseMissing(Activity::class, [
        'id' => $activity->id,
    ]);
});
