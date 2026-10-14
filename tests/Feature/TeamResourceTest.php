<?php

namespace Tests\Feature;

use App\Filament\Resources\Teams\Pages\CreateTeam;
use App\Models\Admin;
use App\Models\Player;
use App\Models\Team;
use App\Models\Territory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TeamResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_discord_role_id_is_required_and_unique(): void
    {
        $this->actingAs(Admin::factory()->create());
        Team::factory()->create(['discord_role_id' => '123']);

        Livewire::test(CreateTeam::class)
            ->fillForm([
                'name' => 'Red',
                'discord_role_id' => '',
                'points' => 0,
            ])
            ->call('create')
            ->assertHasFormErrors(['discord_role_id']);

        Livewire::test(CreateTeam::class)
            ->fillForm([
                'name' => 'Blue',
                'discord_role_id' => '123',
                'points' => 0,
            ])
            ->call('create')
            ->assertHasFormErrors(['discord_role_id']);
    }

    public function test_points_cannot_be_negative(): void
    {
        $this->actingAs(Admin::factory()->create());

        Livewire::test(CreateTeam::class)
            ->fillForm([
                'name' => 'Red',
                'discord_role_id' => '999',
                'points' => -1,
            ])
            ->call('create')
            ->assertHasFormErrors(['points']);
    }

    public function test_team_holding_a_territory_cannot_be_deleted(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin);
        $team = Team::factory()->create();
        Territory::factory()->create([
            'captured_by_team_id' => $team->id,
            'captured_at' => now(),
        ]);

        $this->assertFalse($admin->can('delete', $team));
        $this->assertModelExists($team);
    }

    public function test_team_with_players_cannot_be_deleted(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin);
        $team = Team::factory()->create();
        Player::factory()->create(['team_id' => $team->id]);

        $this->assertFalse($admin->can('delete', $team));
    }
}
