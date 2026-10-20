<?php

use App\Enums\PlayerRank;
use App\Filament\Resources\Teams\Pages\ListTeams;
use App\Models\Admin;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists teams', function () {
    $teams = Team::factory()->count(3)->create();

    livewire(ListTeams::class)
        ->assertOk()
        ->assertCanSeeTableRecords($teams)
        ->assertTableColumnExists('color')
        ->assertTableColumnExists('captain')
        ->assertTableColumnExists('lieutenant')
        ->assertTableColumnExists('soldiers');
});

it('shows the captain, lieutenant, and soldiers for each team', function () {
    $team = Team::factory()->create();

    Player::factory()->create([
        'team_id' => $team->id,
        'name' => 'Captain Alice',
        'rank' => PlayerRank::Captain,
    ]);

    Player::factory()->create([
        'team_id' => $team->id,
        'name' => 'Lieutenant Bob',
        'rank' => PlayerRank::Lieutenant,
    ]);

    Player::factory()->create([
        'team_id' => $team->id,
        'name' => 'Soldier Carol',
        'rank' => PlayerRank::Soldier,
    ]);

    livewire(ListTeams::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$team])
        ->assertSee('Captain Alice')
        ->assertSee('Lieutenant Bob');
});
