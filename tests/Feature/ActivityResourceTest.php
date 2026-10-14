<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Filament\Resources\Activities\Pages\CreateActivity;
use App\Filament\Resources\Activities\Pages\EditActivity;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\Event;
use App\Models\Territory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ActivityResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_names_are_unique_per_territory(): void
    {
        $this->actingAs(Admin::factory()->create());
        $territory = Territory::factory()->create();
        $other = Territory::factory()->create();
        Activity::factory()->create([
            'territory_id' => $territory->id,
            'name' => 'Mining',
        ]);

        Livewire::test(CreateActivity::class)
            ->fillForm([
                'territory_id' => $territory->id,
                'name' => 'Mining',
                'kph' => 0,
            ])
            ->call('create')
            ->assertHasFormErrors(['name']);

        Livewire::test(CreateActivity::class)
            ->fillForm([
                'territory_id' => $other->id,
                'name' => 'Mining',
                'kph' => 0,
            ])
            ->call('create')
            ->assertHasNoFormErrors();
    }

    public function test_moving_an_activity_does_not_retarget_a_completed_attack(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin);
        $event = Event::factory()->pendingAttack()->create();
        $this->assertTrue($event->approve($admin));
        $event->refresh();

        $activity = $event->task->activity;
        $originalTargetId = $event->target_id;
        $destination = Territory::factory()->create();

        Livewire::test(EditActivity::class, ['record' => $activity->id])
            ->fillForm([
                'territory_id' => $destination->id,
                'name' => $activity->name,
                'kph' => $activity->kph,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $event->refresh();

        $this->assertSame($destination->id, $activity->refresh()->territory_id);
        $this->assertSame($originalTargetId, $event->target_id);
        $this->assertSame(EventStatus::Complete, $event->status);
    }
}
