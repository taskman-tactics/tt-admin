<?php

use App\Enums\PlayerRank;
use App\Filament\Resources\Teams\Pages\EditTeam;
use App\Filament\Resources\Teams\Pages\ListTeams;
use App\Models\Admin;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\assertDatabaseHas;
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
        ->assertTableColumnExists('icon_url')
        ->assertTableColumnExists('avatar_url')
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

it('updates a team including icon and avatar uploads', function () {
    Storage::fake('images');

    $team = Team::factory()->create([
        'name' => 'Blue Team',
        'points' => 10,
    ]);

    $icon = UploadedFile::fake()->image('icon.png');
    $avatar = UploadedFile::fake()->image('avatar.png');

    livewire(EditTeam::class, [
        'record' => $team->id,
    ])
        ->fillForm([
            'name' => 'Red Team',
            'points' => 25,
            'icon_url' => $icon,
            'avatar_url' => $avatar,
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $team->refresh();

    expect($team->name)->toBe('Red Team')
        ->and($team->points)->toBe(25)
        ->and($team->icon_url)->not->toBeNull()
        ->and($team->avatar_url)->not->toBeNull();

    Storage::disk('images')->assertExists($team->icon_url);
    Storage::disk('images')->assertExists($team->avatar_url);

    assertDatabaseHas(Team::class, [
        'id' => $team->id,
        'name' => 'Red Team',
        'points' => 25,
        'icon_url' => $team->icon_url,
        'avatar_url' => $team->avatar_url,
    ]);
});
