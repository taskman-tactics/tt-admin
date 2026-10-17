<?php

use App\Filament\Resources\Players\Pages\ListPlayers;
use App\Models\Admin;
use App\Models\Player;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists players', function () {
    $players = Player::factory()->count(3)->create();

    livewire(ListPlayers::class)
        ->assertOk()
        ->assertCanSeeTableRecords($players)
        ->assertTableColumnExists('avatar_url');
});
