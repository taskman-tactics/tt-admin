<?php

use App\Enums\DropTable;
use App\Enums\TaskStrategy;
use App\Filament\Resources\Tasks\TaskResource;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists tasks', function () {
    $tasks = Task::factory()->count(3)->create();

    $page = visit(TaskResource::getUrl('index'));

    $page->assertSee('New task');

    foreach ($tasks as $task) {
        $page->assertSee($task->name);
    }
});

it('creates a task', function () {
    $activity = Activity::factory()->create();

    $page = visit(TaskResource::getUrl('create'))
        ->assertSee('Create Task');

    setFilamentFormState($page, [
        'activity_id' => $activity->id,
        'name' => 'Mine iron',
        'strategy' => TaskStrategy::Regular->value,
        'drop_table' => DropTable::Main->value,
        'drop_rate' => [
            'numerator' => 1,
            'denominator' => 8.5,
        ],
        'attack_roll' => 'slash',
    ]);

    $page->click('button.fi-btn.fi-color-primary[type="submit"]')
        ->assertSee('Created');

    assertDatabaseHas(Task::class, [
        'activity_id' => $activity->id,
        'name' => 'Mine iron',
        'strategy' => TaskStrategy::Regular->value,
        'drop_table' => DropTable::Main->value,
        'drop_rate_numerator' => 1,
        'drop_rate_denominator' => 8.5,
        'attack_roll' => 'slash',
    ]);
});

it('updates a task', function () {
    $task = Task::factory()->create([
        'name' => 'Mine iron',
    ]);

    $page = visit(TaskResource::getUrl('edit', ['record' => $task]))
        ->assertSee('Edit Mine iron');

    setFilamentFormState($page, [
        'name' => 'Chop oak',
        'strategy' => TaskStrategy::MachineGun->value,
        'drop_table' => DropTable::Pre->value,
        'drop_rate' => [
            'numerator' => 1,
            'denominator' => 2,
        ],
        'attack_roll' => 'stab',
    ]);

    $page->click('Save changes')
        ->assertSee('Saved');

    assertDatabaseHas(Task::class, [
        'id' => $task->id,
        'activity_id' => $task->activity_id,
        'name' => 'Chop oak',
        'strategy' => TaskStrategy::MachineGun->value,
        'drop_table' => DropTable::Pre->value,
        'drop_rate_numerator' => 1,
        'drop_rate_denominator' => 2,
        'attack_roll' => 'stab',
    ]);
});

it('deletes a task', function () {
    $task = Task::factory()->create([
        'name' => 'Mine iron',
    ]);

    visit(TaskResource::getUrl('edit', ['record' => $task]))
        ->assertSee('Edit Mine iron')
        ->click('Delete')
        ->click('.fi-modal-footer-actions button[type="submit"]')
        ->assertSee('Deleted');

    assertDatabaseMissing(Task::class, [
        'id' => $task->id,
    ]);
});
