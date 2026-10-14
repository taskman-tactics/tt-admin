<?php

namespace Tests\Feature;

use App\Enums\DropTable;
use App\Filament\Resources\Tasks\Pages\CreateTask;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\Event;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TaskResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_names_are_unique_per_activity(): void
    {
        $this->actingAs(Admin::factory()->create());
        $activity = Activity::factory()->create();
        $other = Activity::factory()->create();
        Task::factory()->create([
            'activity_id' => $activity->id,
            'name' => 'Iron rocks',
        ]);

        Livewire::test(CreateTask::class)
            ->fillForm([
                'activity_id' => $activity->id,
                'name' => 'Iron rocks',
                'drop_table' => DropTable::Main->value,
                'drop_rate' => '0.010000000',
                'attack_roll' => '1-10',
            ])
            ->call('create')
            ->assertHasFormErrors(['name']);

        Livewire::test(CreateTask::class)
            ->fillForm([
                'activity_id' => $other->id,
                'name' => 'Iron rocks',
                'drop_table' => DropTable::Main->value,
                'drop_rate' => '0.010000000',
                'attack_roll' => '1-10',
            ])
            ->call('create')
            ->assertHasNoFormErrors();
    }

    #[DataProvider('invalidDropRates')]
    public function test_drop_rate_must_be_between_zero_and_one(string $dropRate): void
    {
        $this->actingAs(Admin::factory()->create());
        $activity = Activity::factory()->create();

        Livewire::test(CreateTask::class)
            ->fillForm([
                'activity_id' => $activity->id,
                'name' => 'Copper rocks',
                'drop_table' => DropTable::Main->value,
                'drop_rate' => $dropRate,
                'attack_roll' => '1-10',
            ])
            ->call('create')
            ->assertHasFormErrors(['drop_rate']);
    }

    public function test_task_with_an_attack_cannot_be_deleted(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin);
        $event = Event::factory()->pendingAttack()->create();

        $this->assertFalse($admin->can('delete', $event->task));
        $this->assertModelExists($event->task);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function invalidDropRates(): array
    {
        return [
            'zero' => ['0'],
            'one' => ['1'],
            'negative' => ['-0.1'],
        ];
    }
}
