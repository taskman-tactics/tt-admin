<?php

use App\Filament\Resources\Regions\RegionResource;
use App\Models\Admin;
use App\Models\Region;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists regions', function () {
    $regions = Region::factory()->count(3)->create();

    $page = visit(RegionResource::getUrl('index'));

    $page->assertSee('New region');

    foreach ($regions as $region) {
        $page->assertSee($region->name);
    }
});

it('creates a region', function () {
    visit(RegionResource::getUrl('create'))
        ->assertSee('Create Region')
        ->fill('[id="form.name"]', 'Misthalin')
        ->click('button.fi-btn.fi-color-primary[type="submit"]')
        ->assertSee('Created');

    assertDatabaseHas(Region::class, [
        'name' => 'Misthalin',
    ]);
});

it('updates a region', function () {
    $region = Region::factory()->create([
        'name' => 'Misthalin',
    ]);

    visit(RegionResource::getUrl('edit', ['record' => $region]))
        ->assertSee('Edit Misthalin')
        ->fill('[id="form.name"]', 'Kandarin')
        ->click('Save changes')
        ->assertSee('Saved');

    assertDatabaseHas(Region::class, [
        'id' => $region->id,
        'name' => 'Kandarin',
    ]);
});

it('deletes a region', function () {
    $region = Region::factory()->create([
        'name' => 'Misthalin',
    ]);

    visit(RegionResource::getUrl('edit', ['record' => $region]))
        ->assertSee('Edit Misthalin')
        ->click('Delete')
        ->click('.fi-modal-footer-actions button[type="submit"]')
        ->assertSee('Deleted');

    assertDatabaseMissing(Region::class, [
        'id' => $region->id,
    ]);
});
