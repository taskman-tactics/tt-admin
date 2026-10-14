<?php

namespace Tests\Feature;

use App\Filament\Resources\Territories\Pages\CreateTerritory;
use App\Filament\Resources\Territories\Pages\EditTerritory;
use App\Models\Admin;
use App\Models\Event;
use App\Models\Region;
use App\Models\Team;
use App\Models\Territory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TerritoryResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_blank_slug_is_derived_from_the_name(): void
    {
        $this->actingAs(Admin::factory()->create());
        $region = Region::factory()->create();

        Livewire::test(CreateTerritory::class)
            ->fillForm([
                'region_id' => $region->id,
                'name' => 'Camelot',
                'slug' => null,
                'base_hitpoints' => 100,
                'max_hitpoints' => 100,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('territories', [
            'name' => 'Camelot',
            'slug' => 'camelot',
        ]);
    }

    public function test_renaming_a_territory_does_not_change_its_slug(): void
    {
        $this->actingAs(Admin::factory()->create());
        $territory = Territory::factory()->create([
            'name' => 'Camelot',
            'slug' => 'camelot',
            'base_hitpoints' => 100,
            'max_hitpoints' => 100,
            'current_hitpoints' => 100,
        ]);

        Livewire::test(EditTerritory::class, ['record' => $territory->id])
            ->fillForm([
                'region_id' => $territory->region_id,
                'name' => 'Camelot Ruins',
                'slug' => 'camelot',
                'base_hitpoints' => 100,
                'max_hitpoints' => 100,
                'current_hitpoints' => 100,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('camelot', $territory->refresh()->slug);
        $this->assertSame('Camelot Ruins', $territory->name);
    }

    public function test_create_sets_current_hitpoints_from_base_and_leaves_the_holder_empty(): void
    {
        $this->actingAs(Admin::factory()->create());
        $region = Region::factory()->create();

        Livewire::test(CreateTerritory::class)
            ->fillForm([
                'region_id' => $region->id,
                'name' => 'Varrock',
                'slug' => 'varrock',
                'base_hitpoints' => 500,
                'max_hitpoints' => 800,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $territory = Territory::query()->where('slug', 'varrock')->firstOrFail();

        $this->assertSame(500, $territory->current_hitpoints);
        $this->assertNull($territory->captured_by_team_id);
        $this->assertNull($territory->captured_at);
    }

    public function test_editing_standing_does_not_change_events(): void
    {
        $this->actingAs(Admin::factory()->create());
        $event = Event::factory()->pendingAttack()->create();
        $territory = Territory::query()->findOrFail($event->target_id);
        $before = $event->fresh()->only(['id', 'status', 'type', 'target_id', 'actor_id', 'details']);

        Livewire::test(EditTerritory::class, ['record' => $territory->id])
            ->fillForm([
                'region_id' => $territory->region_id,
                'name' => $territory->name,
                'slug' => $territory->slug,
                'base_hitpoints' => $territory->base_hitpoints,
                'max_hitpoints' => $territory->max_hitpoints,
                'current_hitpoints' => 100,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame($before, $event->refresh()->only(['id', 'status', 'type', 'target_id', 'actor_id', 'details']));
        $this->assertSame(1, Event::query()->count());
    }

    #[DataProvider('invalidTerritories')]
    public function test_territory_form_rejects_invalid_standing(array $overrides, array $errors): void
    {
        $this->actingAs(Admin::factory()->create());
        $region = Region::factory()->create();
        Territory::factory()->create([
            'name' => 'Taken',
            'slug' => 'taken',
        ]);

        Livewire::test(CreateTerritory::class)
            ->fillForm([
                'region_id' => $region->id,
                'name' => 'New Territory',
                'slug' => 'new-territory',
                'base_hitpoints' => 100,
                'max_hitpoints' => 100,
                ...$overrides,
            ])
            ->call('create')
            ->assertHasFormErrors($errors);
    }

    public function test_delete_is_denied_when_activities_or_targeting_events_exist(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin);
        $event = Event::factory()->pendingAttack()->create();
        $territory = Territory::query()->findOrFail($event->target_id);

        $this->assertFalse($admin->can('delete', $territory));
        $this->assertModelExists($territory);
    }

    /**
     * @return array<string, array{0: array<string, mixed>, 1: array<int, string>}>
     */
    public static function invalidTerritories(): array
    {
        return [
            'name required' => [['name' => ''], ['name']],
            'slug required' => [['name' => '!!!', 'slug' => ''], ['slug']],
            'slug regex' => [['slug' => 'Camelot'], ['slug']],
            'slug spaces' => [['slug' => 'camelot ruins'], ['slug']],
            'duplicate slug' => [['slug' => 'taken'], ['slug']],
            'duplicate name' => [['name' => 'Taken', 'slug' => 'other-name'], ['name']],
            'base above max' => [['base_hitpoints' => 200, 'max_hitpoints' => 100], ['base_hitpoints']],
        ];
    }

    public function test_holder_and_captured_at_are_required_together(): void
    {
        $this->actingAs(Admin::factory()->create());
        $region = Region::factory()->create();
        $team = Team::factory()->create();

        Livewire::test(CreateTerritory::class)
            ->fillForm([
                'region_id' => $region->id,
                'name' => 'Held',
                'slug' => 'held',
                'base_hitpoints' => 10,
                'max_hitpoints' => 10,
                'captured_by_team_id' => $team->id,
            ])
            ->call('create')
            ->assertHasFormErrors(['captured_at']);

        $this->assertDatabaseMissing('territories', ['slug' => 'held']);
    }

    public function test_current_hitpoints_cannot_exceed_max_on_edit(): void
    {
        $this->actingAs(Admin::factory()->create());
        $territory = Territory::factory()->create([
            'base_hitpoints' => 10,
            'max_hitpoints' => 20,
            'current_hitpoints' => 10,
        ]);

        Livewire::test(EditTerritory::class, ['record' => $territory->id])
            ->fillForm([
                'region_id' => $territory->region_id,
                'name' => $territory->name,
                'slug' => $territory->slug,
                'base_hitpoints' => 10,
                'max_hitpoints' => 20,
                'current_hitpoints' => 50,
            ])
            ->call('save')
            ->assertHasFormErrors(['current_hitpoints']);
    }
}
