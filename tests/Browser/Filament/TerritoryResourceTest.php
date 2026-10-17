<?php

use App\Filament\Resources\Territories\TerritoryResource;
use App\Models\Admin;
use App\Models\Region;
use App\Models\Territory;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists territories', function () {
    $territories = Territory::factory()->count(3)->create();

    $page = visit(TerritoryResource::getUrl('index'));

    $page->assertSee('New territory');

    foreach ($territories as $territory) {
        $page->assertSee($territory->name);
    }
});

it('creates a territory', function () {
    $region = Region::factory()->create();

    $page = visit(TerritoryResource::getUrl('create'))
        ->assertSee('Create Territory');

    setFilamentFormState($page, [
        'region_id' => $region->id,
        'name' => 'Varrock',
        'slug' => 'varrock',
        'base_hitpoints' => 100,
        'max_hitpoints' => 200,
    ]);

    $page->click('button.fi-btn.fi-color-primary[type="submit"]')
        ->assertSee('Created');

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
    $territory = Territory::factory()->create([
        'name' => 'Varrock',
    ]);

    $page = visit(TerritoryResource::getUrl('edit', ['record' => $territory]))
        ->assertSee('Edit Varrock');

    setFilamentFormState($page, [
        'name' => 'Lumbridge',
        'base_hitpoints' => 50,
        'max_hitpoints' => 80,
        'current_hitpoints' => 40,
    ]);

    $page->click('Save changes')
        ->assertSee('Saved');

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
    $territory = Territory::factory()->create([
        'name' => 'Varrock',
    ]);

    visit(TerritoryResource::getUrl('edit', ['record' => $territory]))
        ->assertSee('Edit Varrock')
        ->click('Delete')
        ->click('.fi-modal-footer-actions button[type="submit"]')
        ->assertSee('Deleted');

    assertDatabaseMissing(Territory::class, [
        'id' => $territory->id,
    ]);
});
