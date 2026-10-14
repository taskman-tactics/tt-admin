<?php

namespace Tests\Feature;

use App\Filament\Resources\Regions\Pages\CreateRegion;
use App\Filament\Resources\Regions\Pages\EditRegion;
use App\Filament\Resources\Regions\Pages\ListRegions;
use App\Filament\Resources\Regions\RegionResource;
use App\Filament\Resources\Regions\RelationManagers\TerritoriesRelationManager;
use App\Models\Admin;
use App\Models\Region;
use App\Models\Territory;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegionResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_list_regions(): void
    {
        $this->get(RegionResource::getUrl('index'))
            ->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_admins_can_list_and_create_regions(): void
    {
        $this->actingAs(Admin::factory()->create());

        Livewire::test(ListRegions::class)->assertSuccessful();

        Livewire::test(CreateRegion::class)
            ->fillForm(['name' => 'Kandarin'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('regions', ['name' => 'Kandarin']);
    }

    #[DataProvider('invalidRegionNames')]
    public function test_region_name_is_validated(string $name, bool $seedDuplicate): void
    {
        $this->actingAs(Admin::factory()->create());

        if ($seedDuplicate) {
            Region::factory()->create(['name' => $name]);
        }

        Livewire::test(CreateRegion::class)
            ->fillForm(['name' => $name])
            ->call('create')
            ->assertHasFormErrors(['name']);
    }

    public function test_region_without_territories_can_be_deleted(): void
    {
        $this->actingAs(Admin::factory()->create());
        $region = Region::factory()->create();

        Livewire::test(ListRegions::class)
            ->callTableAction('delete', $region);

        $this->assertModelMissing($region);
    }

    public function test_region_with_a_territory_cannot_be_deleted(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin);
        $region = Region::factory()->create();
        Territory::factory()->create(['region_id' => $region->id]);

        $this->assertFalse($admin->can('delete', $region));

        Livewire::test(ListRegions::class)
            ->assertTableActionHidden('delete', $region);

        $this->assertModelExists($region);
    }

    public function test_territory_relation_manager_sets_the_owning_region(): void
    {
        $this->actingAs(Admin::factory()->create());
        $region = Region::factory()->create();

        Livewire::test(TerritoriesRelationManager::class, [
            'ownerRecord' => $region,
            'pageClass' => EditRegion::class,
        ])
            ->callAction(TestAction::make('create')->table(), [
                'name' => 'Camelot',
                'base_hitpoints' => 10,
                'max_hitpoints' => 20,
            ])
            ->assertHasNoFormErrors();

        $territory = Territory::query()->where('name', 'Camelot')->first();

        $this->assertNotNull($territory);
        $this->assertSame($region->id, $territory->region_id);
        $this->assertSame('camelot', $territory->slug);
        $this->assertSame(10, $territory->current_hitpoints);
    }

    /**
     * @return array<string, array{0: string, 1: bool}>
     */
    public static function invalidRegionNames(): array
    {
        return [
            'required' => ['', false],
            'unique' => ['Kandarin', true],
        ];
    }
}
