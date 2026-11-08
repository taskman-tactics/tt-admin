<?php

use App\Models\Activity;
use App\Models\GameEvent;
use App\Models\Player;
use App\Models\Region;
use App\Models\Task;
use App\Models\Team;
use App\Models\Territory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('lists regions as a public json api collection', function () {
    $region = Region::factory()->create([
        'name' => 'Misthalin',
        'discord_section_id' => '111111111111111111',
    ]);

    $this->getJson('/api/regions')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/vnd.api+json')
        ->assertJsonPath('data.0.type', 'regions')
        ->assertJsonPath('data.0.id', (string) $region->id)
        ->assertJsonPath('data.0.attributes.name', 'Misthalin')
        ->assertJsonPath('data.0.attributes.discord_section_id', '111111111111111111');
});

it('lists territories as a public json api collection', function () {
    $territory = Territory::factory()->create([
        'name' => 'Lumbridge',
        'discord_channel_id' => '222222222222222222',
    ]);

    $this->getJson('/api/territories')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/vnd.api+json')
        ->assertJsonPath('data.0.type', 'territories')
        ->assertJsonPath('data.0.id', (string) $territory->id)
        ->assertJsonPath('data.0.attributes.name', 'Lumbridge')
        ->assertJsonPath('data.0.attributes.slug', $territory->slug)
        ->assertJsonPath('data.0.attributes.discord_channel_id', '222222222222222222');
});

it('lists activities as a public json api collection', function () {
    $activity = Activity::factory()->create([
        'name' => 'Goblin Raids',
        'kph' => 42.5,
        'notes' => 'East of Lumbridge.',
    ]);

    $this->getJson('/api/activities')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/vnd.api+json')
        ->assertJsonPath('data.0.type', 'activities')
        ->assertJsonPath('data.0.id', (string) $activity->id)
        ->assertJsonPath('data.0.attributes.name', 'Goblin Raids')
        ->assertJsonPath('data.0.attributes.kph', 42.5)
        ->assertJsonPath('data.0.attributes.notes', 'East of Lumbridge.');
});

it('lists tasks as a public json api collection', function () {
    $task = Task::factory()->create([
        'name' => 'Bronze Dagger',
        'drop_rate_numerator' => 1,
        'drop_rate_denominator' => 8,
        'notes' => 'Common early drop.',
    ]);

    $this->getJson('/api/tasks')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/vnd.api+json')
        ->assertJsonPath('data.0.type', 'tasks')
        ->assertJsonPath('data.0.id', (string) $task->id)
        ->assertJsonPath('data.0.attributes.name', 'Bronze Dagger')
        ->assertJsonPath('data.0.attributes.drop_rate', 0.125)
        ->assertJsonPath('data.0.attributes.notes', 'Common early drop.');
});

it('lists teams as a public json api collection', function () {
    Storage::fake('public');

    $team = Team::factory()->withImages()->create(['name' => 'Blue Team', 'points' => 100]);

    $this->getJson('/api/teams')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/vnd.api+json')
        ->assertJsonPath('data.0.type', 'teams')
        ->assertJsonPath('data.0.id', (string) $team->id)
        ->assertJsonPath('data.0.attributes.name', 'Blue Team')
        ->assertJsonMissingPath('data.0.attributes.points')
        ->assertJsonPath('data.0.attributes.icon_url', $team->icon_public_url)
        ->assertJsonPath('data.0.attributes.avatar_url', $team->avatar_public_url);
});

it('omits points from included teams', function () {
    Storage::fake('public');

    $team = Team::factory()->withImages()->create(['name' => 'Blue Team', 'points' => 100]);
    $player = Player::factory()->create(['name' => 'Zezima', 'team_id' => $team->id]);

    $this->getJson('/api/players?include=team')
        ->assertOk()
        ->assertJsonPath('data.0.id', (string) $player->id)
        ->assertJsonPath('included.0.type', 'teams')
        ->assertJsonPath('included.0.id', (string) $team->id)
        ->assertJsonMissingPath('included.0.attributes.points');
});

it('lists players as a public json api collection', function () {
    $player = Player::factory()->create(['name' => 'Zezima']);

    $this->getJson('/api/players')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/vnd.api+json')
        ->assertJsonPath('data.0.type', 'players')
        ->assertJsonPath('data.0.id', (string) $player->id)
        ->assertJsonPath('data.0.attributes.name', 'Zezima')
        ->assertJsonPath('data.0.attributes.type', $player->type->value)
        ->assertJsonPath('data.0.attributes.rank', $player->rank->value);
});

it('lists only territory captured game events', function () {
    $team = Team::factory()->create();
    $territory = Territory::factory()->create();
    $capture = GameEvent::factory()->territoryCaptured($team, $territory)->create();
    GameEvent::factory()->create(['event' => 'App\\Game\\Events\\PointsAwarded']);
    GameEvent::factory()->create(['event' => 'App\\Game\\Events\\SubmissionApproved']);

    $this->getJson('/api/game-events')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/vnd.api+json')
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.type', 'game_events')
        ->assertJsonPath('data.0.id', (string) $capture->id)
        ->assertJsonPath('data.0.attributes.event', GameEvent::TERRITORY_CAPTURED);
});

it('exposes only public team, territory and previous team attributes on game event payloads', function () {
    Storage::fake('public');

    $team = Team::factory()->withImages()->create(['name' => 'Blue Team', 'points' => 100, 'troops' => 40]);
    $previousTeam = Team::factory()->create(['name' => 'Red Team', 'points' => 60, 'troops' => 10]);
    $territory = Territory::factory()->create(['name' => 'Lumbridge']);
    GameEvent::factory()->territoryCaptured($team, $territory, $previousTeam)->create();

    $response = $this->getJson('/api/game-events')->assertOk();

    expect($response->json('data.0.attributes.payload'))->toHaveKeys(['team', 'territory', 'previousTeam'])->toHaveCount(3)
        ->and($response->json('data.0.attributes.payload.team'))->not->toHaveKeys(['points', 'troops', 'discord_section_id'])
        ->and($response->json('data.0.attributes.payload.previousTeam'))->not->toHaveKeys(['points', 'troops', 'discord_section_id']);

    $response
        ->assertJsonPath('data.0.attributes.payload.team.id', (string) $team->id)
        ->assertJsonPath('data.0.attributes.payload.team.name', 'Blue Team')
        ->assertJsonPath('data.0.attributes.payload.team.icon_url', $team->icon_public_url)
        ->assertJsonPath('data.0.attributes.payload.territory.id', (string) $territory->id)
        ->assertJsonPath('data.0.attributes.payload.territory.name', 'Lumbridge')
        ->assertJsonPath('data.0.attributes.payload.territory.slug', $territory->slug)
        ->assertJsonPath('data.0.attributes.payload.previousTeam.id', (string) $previousTeam->id)
        ->assertJsonPath('data.0.attributes.payload.previousTeam.name', 'Red Team');
});

it('returns a null previous team for first captures', function () {
    GameEvent::factory()->territoryCaptured(Team::factory()->create(), Territory::factory()->create())->create();

    $this->getJson('/api/game-events')
        ->assertOk()
        ->assertJsonPath('data.0.attributes.payload.previousTeam', null);
});

it('includes related resources when requested', function () {
    $region = Region::factory()->create(['name' => 'Asgarnia']);
    Territory::factory()->create([
        'region_id' => $region->id,
        'name' => 'Falador',
    ]);

    $this->getJson('/api/regions?include=territories')
        ->assertOk()
        ->assertJsonPath('data.0.relationships.territories.data.0.type', 'territories')
        ->assertJsonPath('included.0.type', 'territories')
        ->assertJsonPath('included.0.attributes.name', 'Falador');
});

it('includes adjacent territories for a territory when requested', function () {
    $lumbridge = Territory::factory()->create(['name' => 'Lumbridge']);
    $draynor = Territory::factory()->create(['name' => 'Draynor']);
    $lumbridge->attachAdjacent($draynor);

    $this->getJson('/api/territories?include=adjacentTerritories')
        ->assertOk()
        ->assertJsonFragment([
            'type' => 'territories',
            'id' => (string) $draynor->id,
        ]);
});
