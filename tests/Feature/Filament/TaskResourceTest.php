<?php

use App\Enums\DropTable;
use App\Enums\TaskStrategy;
use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Regions\RegionResource;
use App\Filament\Resources\Tasks\Pages\CreateTask;
use App\Filament\Resources\Tasks\Pages\EditTask;
use App\Filament\Resources\Tasks\Pages\ListTasks;
use App\Filament\Resources\Territories\TerritoryResource;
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

it('links the activity column to the activity edit page', function () {
    $task = Task::factory()->create();
    $activityUrl = ActivityResource::getUrl('edit', ['record' => $task->activity]);

    livewire(ListTasks::class)
        ->assertOk()
        ->assertSee($activityUrl, escape: false);
});

it('includes ancestors in edit breadcrumbs', function () {
    $task = Task::factory()->create();
    $activity = $task->activity;
    $territory = $activity->territory;
    $region = $territory->region;
    $regionUrl = RegionResource::getUrl('edit', ['record' => $region]);
    $territoryUrl = TerritoryResource::getUrl('edit', ['record' => $territory]);
    $activityUrl = ActivityResource::getUrl('edit', ['record' => $activity]);

    $component = livewire(EditTask::class, [
        'record' => $task->id,
    ]);

    $component->assertOk();

    $breadcrumbs = $component->instance()->getBreadcrumbs();

    expect($breadcrumbs)->toHaveKey($regionUrl)
        ->and($breadcrumbs[$regionUrl])->toBe($region->name)
        ->and($breadcrumbs)->toHaveKey($territoryUrl)
        ->and($breadcrumbs[$territoryUrl])->toBe($territory->name)
        ->and($breadcrumbs)->toHaveKey($activityUrl)
        ->and($breadcrumbs[$activityUrl])->toBe($activity->name);
});

it('displays drop rate as a fraction', function () {
    $task = Task::factory()->create([
        'drop_rate_numerator' => 1,
        'drop_rate_denominator' => 150,
    ]);

    livewire(ListTasks::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$task])
        ->assertSee('1 / 150');
});

it('creates a task', function () {
    $activity = Activity::factory()->create();

    livewire(CreateTask::class)
        ->fillForm([
            'activity_id' => $activity->id,
            'name' => 'Mine iron',
            'strategy' => TaskStrategy::Regular->value,
            'drop_table' => DropTable::Main->value,
            'drop_rate' => [
                'numerator' => 1,
                'denominator' => 8.5,
            ],
            'attack_roll' => 'slash',
            'notes' => 'Watch for rockslides.',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseHas(Task::class, [
        'activity_id' => $activity->id,
        'name' => 'Mine iron',
        'strategy' => TaskStrategy::Regular->value,
        'drop_table' => DropTable::Main->value,
        'drop_rate_numerator' => 1,
        'drop_rate_denominator' => 8.5,
        'attack_roll' => 'slash',
        'notes' => 'Watch for rockslides.',
    ]);
});

it('rejects a drop rate greater than 1', function () {
    $activity = Activity::factory()->create();

    livewire(CreateTask::class)
        ->fillForm([
            'activity_id' => $activity->id,
            'name' => 'Mine iron',
            'strategy' => TaskStrategy::Regular->value,
            'drop_table' => DropTable::Main->value,
            'drop_rate' => [
                'numerator' => 2,
                'denominator' => 1,
            ],
            'attack_roll' => 'slash',
        ])
        ->call('create')
        ->assertHasFormErrors(['drop_rate'])
        ->assertNotNotified();
});

it('updates a task', function () {
    $task = Task::factory()->create();

    livewire(EditTask::class, [
        'record' => $task->id,
    ])
        ->fillForm([
            'name' => 'Chop oak',
            'strategy' => TaskStrategy::MachineGun->value,
            'drop_table' => DropTable::Pre->value,
            'drop_rate' => [
                'numerator' => 1,
                'denominator' => 2,
            ],
            'attack_roll' => 'stab',
            'notes' => 'Best with dragon axe.',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    assertDatabaseHas(Task::class, [
        'id' => $task->id,
        'activity_id' => $task->activity_id,
        'name' => 'Chop oak',
        'strategy' => TaskStrategy::MachineGun->value,
        'drop_table' => DropTable::Pre->value,
        'drop_rate_numerator' => 1,
        'drop_rate_denominator' => 2,
        'attack_roll' => 'stab',
        'notes' => 'Best with dragon axe.',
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
