<?php

use App\Filament\Resources\Reinforcements\Pages\ListReinforcements;
use App\Filament\Resources\Reinforcements\Pages\ViewReinforcement;
use App\Models\Admin;
use App\Models\Reinforcement;
use Illuminate\Foundation\Testing\RefreshDatabase;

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

it('views a reinforcement with a dispatcher', function () {
    $reinforcement = Reinforcement::factory()->create();

    livewire(ViewReinforcement::class, [
        'record' => $reinforcement->getRouteKey(),
    ])
        ->assertOk()
        ->assertSee($reinforcement->dispatchedBy->name);
});
