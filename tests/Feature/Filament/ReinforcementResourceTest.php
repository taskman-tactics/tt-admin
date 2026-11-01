<?php

use App\Enums\ReinforcementStatus;
use App\Filament\Resources\Reinforcements\Pages\EditReinforcement;
use App\Filament\Resources\Reinforcements\Pages\ListReinforcements;
use App\Filament\Resources\Reinforcements\Pages\ViewReinforcement;
use App\Filament\Resources\Reinforcements\ReinforcementResource;
use App\Models\Admin;
use App\Models\Player;
use App\Models\Reinforcement;
use App\Models\Team;
use App\Models\Territory;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists reinforcements with a dispatcher', function () {
    $reinforcements = Reinforcement::factory()->count(3)->create();

    livewire(ListReinforcements::class)
        ->assertOk()
        ->assertCanSeeTableRecords($reinforcements);
});

it('links each table row to the reinforcement edit page', function () {
    $reinforcement = Reinforcement::factory()->create();
    $editUrl = ReinforcementResource::getUrl('edit', ['record' => $reinforcement]);

    livewire(ListReinforcements::class)
        ->assertOk()
        ->assertSee($editUrl, escape: false);
});

it('views a reinforcement with a dispatcher', function () {
    $reinforcement = Reinforcement::factory()->create();

    livewire(ViewReinforcement::class, [
        'record' => $reinforcement->getRouteKey(),
    ])
        ->assertOk()
        ->assertSee($reinforcement->dispatchedBy->name);
});

it('does not allow creating reinforcements', function () {
    expect(ReinforcementResource::canCreate())->toBeFalse();

    livewire(ListReinforcements::class)
        ->assertOk()
        ->assertActionDoesNotExist(CreateAction::class);
});

it('updates a reinforcement', function () {
    $reinforcement = Reinforcement::factory()->create();
    $team = Team::factory()->create();
    $territory = Territory::factory()->create();
    $player = Player::factory()->create();

    livewire(EditReinforcement::class, [
        'record' => $reinforcement->getRouteKey(),
    ])
        ->fillForm([
            'status' => ReinforcementStatus::Returned->value,
            'team_id' => $team->id,
            'territory_id' => $territory->id,
            'size' => 4,
            'troops' => 40,
            'dispatched_by' => $player->id,
            'arrives_at' => '2026-11-01 15:30:00',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    assertDatabaseHas(Reinforcement::class, [
        'id' => $reinforcement->id,
        'status' => ReinforcementStatus::Returned->value,
        'team_id' => $team->id,
        'territory_id' => $territory->id,
        'size' => 4,
        'troops' => 40,
        'dispatched_by' => $player->id,
    ]);

    expect($reinforcement->fresh()->arrives_at->format('Y-m-d H:i:s'))
        ->toBe('2026-11-01 15:30:00');
});

it('does not allow deleting reinforcements', function () {
    $reinforcement = Reinforcement::factory()->create();

    expect(ReinforcementResource::canDelete($reinforcement))->toBeFalse()
        ->and(ReinforcementResource::canDeleteAny())->toBeFalse();

    livewire(EditReinforcement::class, [
        'record' => $reinforcement->getRouteKey(),
    ])
        ->assertOk()
        ->assertActionDoesNotExist(DeleteAction::class);
});
