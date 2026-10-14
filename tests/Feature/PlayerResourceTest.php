<?php

namespace Tests\Feature;

use App\Enums\PlayerType;
use App\Filament\Resources\Players\Pages\CreatePlayer;
use App\Models\Admin;
use App\Models\Event;
use App\Models\Player;
use App\Models\Team;
use App\Models\Territory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PlayerResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_discord_id_is_required_and_unique(): void
    {
        $this->actingAs(Admin::factory()->create());
        $team = Team::factory()->create();
        Player::factory()->create(['discord_id' => 'alice-discord']);

        Livewire::test(CreatePlayer::class)
            ->fillForm([
                'team_id' => $team->id,
                'name' => 'Alice',
                'type' => PlayerType::Contestant->value,
                'discord_id' => '',
            ])
            ->call('create')
            ->assertHasFormErrors(['discord_id']);

        Livewire::test(CreatePlayer::class)
            ->fillForm([
                'team_id' => $team->id,
                'name' => 'Alice',
                'type' => PlayerType::Contestant->value,
                'discord_id' => 'alice-discord',
            ])
            ->call('create')
            ->assertHasFormErrors(['discord_id']);
    }

    public function test_player_requires_a_team(): void
    {
        $this->actingAs(Admin::factory()->create());

        Livewire::test(CreatePlayer::class)
            ->fillForm([
                'name' => 'Alice',
                'type' => PlayerType::Contestant->value,
                'discord_id' => 'new-discord',
            ])
            ->call('create')
            ->assertHasFormErrors(['team_id']);
    }

    public function test_moving_a_player_does_not_change_a_completed_capture_or_points(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin);
        $red = Team::factory()->create(['name' => 'Red', 'points' => 40]);
        $blue = Team::factory()->create(['name' => 'Blue', 'points' => 5]);
        $alice = Player::factory()->contestant()->create(['team_id' => $red->id, 'name' => 'Alice']);
        $territory = Territory::factory()->create([
            'base_hitpoints' => 100,
            'max_hitpoints' => 100,
            'current_hitpoints' => 0,
        ]);
        $event = Event::factory()->pendingCapture()->create([
            'actor_type' => Player::class,
            'actor_id' => $alice->id,
            'target_type' => Territory::class,
            'target_id' => $territory->id,
        ]);

        $this->assertTrue($event->approve($admin));

        $alice->update(['team_id' => $blue->id]);

        $territory->refresh();
        $red->refresh();

        $this->assertSame($red->id, $territory->captured_by_team_id);
        $this->assertSame(40, $red->points);
        $this->assertSame(5, $blue->refresh()->points);
    }
}
