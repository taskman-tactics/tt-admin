<?php

use App\Enums\PlayerRank;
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
        ->assertTableColumnExists('avatar_url')
        ->assertTableColumnExists('rank');
});

it('casts rank to a player rank', function () {
    $player = Player::factory()->create([
        'rank' => PlayerRank::Captain,
    ]);

    expect($player->refresh()->rank)->toBe(PlayerRank::Captain);
});
