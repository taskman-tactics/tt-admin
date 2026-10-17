<?php

use App\Enums\DropTable;
use App\Filament\Resources\Tasks\Pages\CreateTask;
use App\Filament\Resources\Tasks\Pages\EditTask;
use App\Filament\Resources\Tasks\Pages\ListTasks;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\Task;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists tasks', function () {
    $tasks = Task::factory()->count(3)->create();

    livewire(ListTasks::class)
        ->assertOk()
        ->assertCanSeeTableRecords($tasks);
});

it('creates a task', function () {
    $activity = Activity::factory()->create();

    livewire(CreateTask::class)
        ->fillForm([
            'activity_id' => $activity->id,
            'name' => 'Mine iron',
            'drop_table' => DropTable::Main->value,
            'drop_rate' => '0.125',
            'attack_roll' => 'slash',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseHas(Task::class, [
        'activity_id' => $activity->id,
        'name' => 'Mine iron',
        'drop_table' => DropTable::Main->value,
        'drop_rate' => '0.125000000',
        'attack_roll' => 'slash',
    ]);
});

it('updates a task', function () {
    $task = Task::factory()->create();

    livewire(EditTask::class, [
        'record' => $task->id,
    ])
        ->fillForm([
            'name' => 'Chop oak',
            'drop_table' => DropTable::Pre->value,
            'drop_rate' => '0.5',
            'attack_roll' => 'stab',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    assertDatabaseHas(Task::class, [
        'id' => $task->id,
        'activity_id' => $task->activity_id,
        'name' => 'Chop oak',
        'drop_table' => DropTable::Pre->value,
        'drop_rate' => '0.500000000',
        'attack_roll' => 'stab',
    ]);
});

it('deletes a task', function () {
    $task = Task::factory()->create();

    livewire(EditTask::class, [
        'record' => $task->id,
    ])
        ->callAction(DeleteAction::class)
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseMissing(Task::class, [
        'id' => $task->id,
    ]);
});
