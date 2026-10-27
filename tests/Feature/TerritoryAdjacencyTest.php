<?php

use App\Filament\Resources\Territories\Pages\EditTerritory;
use App\Models\Admin;
use App\Models\Territory;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

it('attaches adjacency in both directions', function () {
    $alpha = Territory::factory()->create(['name' => 'Alpha']);
    $bravo = Territory::factory()->create(['name' => 'Bravo']);

    $alpha->attachAdjacent($bravo);

    expect($alpha->fresh()->adjacentTerritories->pluck('id')->all())->toContain($bravo->id)
        ->and($bravo->fresh()->adjacentTerritories->pluck('id')->all())->toContain($alpha->id);
});

it('detaches adjacency in both directions', function () {
    $alpha = Territory::factory()->create(['name' => 'Alpha']);
    $bravo = Territory::factory()->create(['name' => 'Bravo']);

    $alpha->attachAdjacent($bravo);
    $alpha->detachAdjacent($bravo);

    expect($alpha->fresh()->adjacentTerritories)->toHaveCount(0)
        ->and($bravo->fresh()->adjacentTerritories)->toHaveCount(0);
});

it('syncs adjacencies while keeping reverse links consistent', function () {
    $alpha = Territory::factory()->create(['name' => 'Alpha']);
    $bravo = Territory::factory()->create(['name' => 'Bravo']);
    $charlie = Territory::factory()->create(['name' => 'Charlie']);

    $alpha->syncAdjacentTerritories([$bravo->id, $charlie->id]);

    expect($bravo->fresh()->adjacentTerritories->pluck('id')->all())->toContain($alpha->id)
        ->and($charlie->fresh()->adjacentTerritories->pluck('id')->all())->toContain($alpha->id);

    $alpha->syncAdjacentTerritories([$bravo->id]);

    expect($alpha->fresh()->adjacentTerritories->pluck('id')->all())->toBe([$bravo->id])
        ->and($bravo->fresh()->adjacentTerritories->pluck('id')->all())->toContain($alpha->id)
        ->and($charlie->fresh()->adjacentTerritories)->toHaveCount(0);
});

it('does not attach a territory to itself', function () {
    $alpha = Territory::factory()->create(['name' => 'Alpha']);

    $alpha->attachAdjacent($alpha);
    $alpha->syncAdjacentTerritories([$alpha->id]);

    expect($alpha->fresh()->adjacentTerritories)->toHaveCount(0);
});

it('saves adjacent territories from the filament edit form bidirectionally', function () {
    $this->actingAs(Admin::factory()->create());

    $alpha = Territory::factory()->create(['name' => 'Alpha']);
    $bravo = Territory::factory()->create(['name' => 'Bravo']);

    livewire(EditTerritory::class, [
        'record' => $alpha->id,
    ])
        ->fillForm([
            'adjacentTerritories' => [$bravo->id],
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect($alpha->fresh()->adjacentTerritories->pluck('id')->all())->toContain($bravo->id)
        ->and($bravo->fresh()->adjacentTerritories->pluck('id')->all())->toContain($alpha->id);
});
