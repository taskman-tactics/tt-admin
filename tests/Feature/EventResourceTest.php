<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\EventType;
use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Models\Admin;
use App\Models\Event;
use App\Models\Player;
use App\Models\Task;
use App\Models\Team;
use App\Models\Territory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EventResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_tab_shows_only_pending_events(): void
    {
        $this->actingAs(Admin::factory()->create());
        $pending = Event::factory()->pendingAttack()->create();
        $complete = Event::factory()->completePoints()->create();

        Livewire::test(ListEvents::class)
            ->assertCanSeeTableRecords([$pending, $complete])
            ->set('activeTab', 'pending')
            ->assertCanSeeTableRecords([$pending])
            ->assertCanNotSeeTableRecords([$complete]);
    }

    public function test_attack_create_targets_the_task_territory(): void
    {
        $this->actingAs(Admin::factory()->create());
        $task = Task::factory()->create();
        $player = Player::factory()->contestant()->create();

        Livewire::test(CreateEvent::class)
            ->fillForm([
                'type' => EventType::Attack->value,
                'actor_id' => $player->id,
                'task_id' => $task->id,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $event = Event::query()->firstOrFail();

        $this->assertSame(EventStatus::Pending, $event->status);
        $this->assertSame(EventType::Attack, $event->type);
        $this->assertSame($task->activity->territory_id, $event->target_id);
        $this->assertSame(Territory::class, $event->target_type);
        $this->assertSame([], $event->details);
        $this->assertNull($event->approver_id);
    }

    public function test_tasker_cannot_be_the_attack_actor(): void
    {
        $this->actingAs(Admin::factory()->create());
        $task = Task::factory()->create();
        $tasker = Player::factory()->tasker()->create();

        Livewire::test(CreateEvent::class)
            ->fillForm([
                'type' => EventType::Attack->value,
                'actor_id' => $tasker->id,
                'task_id' => $task->id,
            ])
            ->call('create')
            ->assertHasFormErrors(['actor_id']);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_editing_a_pending_attack_retargets_from_the_new_task(): void
    {
        $this->actingAs(Admin::factory()->create());
        $event = Event::factory()->pendingAttack()->create();
        $otherTask = Task::factory()->create();

        Livewire::test(EditEvent::class, ['record' => $event->id])
            ->fillForm([
                'type' => EventType::Attack->value,
                'actor_id' => $event->actor_id,
                'task_id' => $otherTask->id,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $event->refresh();

        $this->assertSame(EventStatus::Pending, $event->status);
        $this->assertSame($otherTask->activity->territory_id, $event->target_id);
    }

    public function test_approving_an_attack_completes_it_without_changing_hitpoints(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin);
        $event = Event::factory()->pendingAttack()->create();
        $territory = Territory::query()->findOrFail($event->target_id);
        $hitpoints = $territory->current_hitpoints;

        Livewire::test(EditEvent::class, ['record' => $event->id])
            ->callAction('approve')
            ->assertNotified('Event approved.');

        $event->refresh();
        $territory->refresh();

        $this->assertSame(EventStatus::Complete, $event->status);
        $this->assertSame($admin->id, $event->approver_id);
        $this->assertSame($hitpoints, $territory->current_hitpoints);
    }

    public function test_cancelling_a_pending_event_leaves_the_approver_empty(): void
    {
        $this->actingAs(Admin::factory()->create());
        $event = Event::factory()->pendingAttack()->create();

        Livewire::test(EditEvent::class, ['record' => $event->id])
            ->callAction('cancel')
            ->assertNotified('Event cancelled.');

        $event->refresh();

        $this->assertSame(EventStatus::Cancelled, $event->status);
        $this->assertNull($event->approver_id);
    }

    public function test_capture_is_refused_when_hitpoints_are_not_zero(): void
    {
        $this->actingAs(Admin::factory()->create());
        $player = Player::factory()->contestant()->create();
        $territory = Territory::factory()->create([
            'base_hitpoints' => 100,
            'max_hitpoints' => 100,
            'current_hitpoints' => 40,
        ]);

        Livewire::test(CreateEvent::class)
            ->fillForm([
                'type' => EventType::Capture->value,
                'actor_id' => $player->id,
                'target_id' => $territory->id,
            ])
            ->call('create')
            ->assertHasFormErrors(['target_id']);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_capture_at_zero_hitpoints_is_pending_without_a_team(): void
    {
        $this->actingAs(Admin::factory()->create());
        $player = Player::factory()->contestant()->create();
        $territory = Territory::factory()->create([
            'base_hitpoints' => 80,
            'max_hitpoints' => 80,
            'current_hitpoints' => 0,
        ]);

        Livewire::test(CreateEvent::class)
            ->fillForm([
                'type' => EventType::Capture->value,
                'actor_id' => $player->id,
                'target_id' => $territory->id,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $event = Event::query()->firstOrFail();

        $this->assertSame(EventStatus::Pending, $event->status);
        $this->assertSame(EventType::Capture, $event->type);
        $this->assertNull($event->approver_id);
        $this->assertSame([], $event->details);
        $this->assertNull($territory->refresh()->captured_by_team_id);
    }

    public function test_capture_approval_uses_the_actors_team_at_approval_time(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin);
        $red = Team::factory()->create(['name' => 'Red']);
        $blue = Team::factory()->create(['name' => 'Blue']);
        $alice = Player::factory()->contestant()->create(['team_id' => $red->id, 'name' => 'Alice']);
        $territory = Territory::factory()->create([
            'base_hitpoints' => 120,
            'max_hitpoints' => 120,
            'current_hitpoints' => 0,
        ]);
        $event = Event::factory()->pendingCapture()->create([
            'actor_type' => Player::class,
            'actor_id' => $alice->id,
            'target_type' => Territory::class,
            'target_id' => $territory->id,
        ]);

        $alice->update(['team_id' => $blue->id]);

        Livewire::test(EditEvent::class, ['record' => $event->id])
            ->callAction('approve')
            ->assertNotified('Event approved.');

        $territory->refresh();
        $event->refresh();

        $this->assertSame($blue->id, $territory->captured_by_team_id);
        $this->assertSame(120, $territory->current_hitpoints);
        $this->assertNotNull($territory->captured_at);
        $this->assertSame(EventStatus::Complete, $event->status);
        $this->assertSame($admin->id, $event->approver_id);
    }

    public function test_capture_approval_does_nothing_when_hitpoints_are_no_longer_zero(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin);
        $event = Event::factory()->pendingCapture()->create();
        $territory = Territory::query()->findOrFail($event->target_id);
        $territory->update(['current_hitpoints' => 15]);

        Livewire::test(EditEvent::class, ['record' => $event->id])
            ->callAction('approve')
            ->assertNotified('Capture not applied; territory hitpoints are not 0.');

        $event->refresh();
        $territory->refresh();

        $this->assertSame(EventStatus::Pending, $event->status);
        $this->assertNull($event->approver_id);
        $this->assertSame(15, $territory->current_hitpoints);
        $this->assertNull($territory->captured_by_team_id);
    }

    public function test_points_create_applies_a_positive_delta(): void
    {
        $this->actingAs(Admin::factory()->create());
        $team = Team::factory()->create(['points' => 10]);

        Livewire::test(CreateEvent::class)
            ->fillForm([
                'type' => EventType::Points->value,
                'actor_id' => $team->id,
                'details' => [
                    'delta' => 5,
                    'reason' => 'week one',
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $event = Event::query()->firstOrFail();

        $this->assertSame(15, $team->refresh()->points);
        $this->assertSame(EventStatus::Complete, $event->status);
        $this->assertNull($event->approver_id);
        $this->assertSame($team->id, $event->actor_id);
        $this->assertSame($team->id, $event->target_id);
    }

    public function test_points_create_floors_at_zero(): void
    {
        $this->actingAs(Admin::factory()->create());
        $team = Team::factory()->create(['points' => 5]);

        Livewire::test(CreateEvent::class)
            ->fillForm([
                'type' => EventType::Points->value,
                'actor_id' => $team->id,
                'details' => [
                    'delta' => -30,
                    'reason' => 'penalty',
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame(0, $team->refresh()->points);
    }

    public function test_points_reject_a_zero_delta_and_a_missing_reason(): void
    {
        $this->actingAs(Admin::factory()->create());
        $team = Team::factory()->create(['points' => 10]);

        Livewire::test(CreateEvent::class)
            ->fillForm([
                'type' => EventType::Points->value,
                'actor_id' => $team->id,
                'details' => [
                    'delta' => 0,
                    'reason' => '',
                ],
            ])
            ->call('create')
            ->assertHasFormErrors(['details.delta', 'details.reason']);

        $this->assertSame(10, $team->refresh()->points);
        $this->assertDatabaseCount('events', 0);
    }

    public function test_points_events_cannot_be_approved_or_edited(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin);
        $event = Event::factory()->completePoints()->create();

        $this->assertFalse($admin->can('update', $event));

        Livewire::test(ListEvents::class)
            ->assertTableActionHidden('approve', $event)
            ->assertTableActionHidden('edit', $event);

        $this->get(EventResource::getUrl('edit', ['record' => $event]))
            ->assertForbidden();
    }

    public function test_complete_and_cancelled_events_cannot_be_updated_and_complete_events_cannot_be_deleted(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin);
        $complete = Event::factory()->completePoints()->create();
        $cancelled = Event::factory()->pendingAttack()->create();
        $cancelled->cancel();
        $pending = Event::factory()->pendingAttack()->create();

        $this->assertFalse($admin->can('update', $complete));
        $this->assertFalse($admin->can('update', $cancelled->refresh()));
        $this->assertFalse($admin->can('delete', $complete));
        $this->assertTrue($admin->can('delete', $cancelled));
        $this->assertTrue($admin->can('delete', $pending));

        Livewire::test(ListEvents::class)
            ->assertTableActionHidden('delete', $complete)
            ->callTableAction('delete', $cancelled)
            ->callTableAction('delete', $pending);

        $this->assertModelExists($complete);
        $this->assertModelMissing($cancelled);
        $this->assertModelMissing($pending);
    }
}
