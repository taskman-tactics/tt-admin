<?php

use App\Enums\DropTable;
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
        'drop_table' => DropTable::Main->value,
        'drop_rate' => '0.125',
        'attack_roll' => 'slash',
    ]);

    $page->click('button.fi-btn.fi-color-primary[type="submit"]')
        ->assertSee('Created');

    assertDatabaseHas(Task::class, [
        'activity_id' => $activity->id,
        'name' => 'Mine iron',
        'drop_table' => DropTable::Main->value,
        'drop_rate' => '0.125000000',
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
        'drop_table' => DropTable::Pre->value,
        'drop_rate' => '0.5',
        'attack_roll' => 'stab',
    ]);

    $page->click('Save changes')
        ->assertSee('Saved');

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
