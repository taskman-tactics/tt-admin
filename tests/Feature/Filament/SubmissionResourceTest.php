<?php

use App\Enums\SubmissionStatus;
use App\Filament\Resources\Submissions\Pages\EditSubmission;
use App\Filament\Resources\Submissions\Pages\ListSubmissions;
use App\Filament\Resources\Submissions\SubmissionResource;
use App\Filament\Resources\Tasks\TaskResource;
use App\Models\Admin;
use App\Models\Modifier;
use App\Models\Player;
use App\Models\Submission;
use App\Models\Task;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists submissions', function () {
    $submissions = Submission::factory()->count(3)->create();

    livewire(ListSubmissions::class)
        ->assertOk()
        ->assertCanSeeTableRecords($submissions);
});

it('links the task column to the task edit page', function () {
    $submission = Submission::factory()->create();
    $taskUrl = TaskResource::getUrl('edit', ['record' => $submission->task]);

    livewire(ListSubmissions::class)
        ->assertOk()
        ->assertSee($taskUrl, escape: false);
});

it('does not allow creating submissions', function () {
    expect(SubmissionResource::canCreate())->toBeFalse();

    livewire(ListSubmissions::class)
        ->assertOk()
        ->assertActionDoesNotExist(CreateAction::class);
});

it('updates a submission', function () {
    $submission = Submission::factory()->create();
    $task = Task::factory()->create();
    $player = Player::factory()->create();
    $approver = Admin::factory()->create();
    $modifiers = Modifier::factory()->count(2)->create();

    livewire(EditSubmission::class, [
        'record' => $submission->id,
    ])
        ->fillForm([
            'status' => SubmissionStatus::Approved->value,
            'task_id' => $task->id,
            'submitted_by' => $player->id,
            'modifiers' => $modifiers->pluck('id')->all(),
            'discord_thread_id' => '123456789012345678',
            'approved_at' => '2026-10-29 12:00:00',
            'approved_by' => $approver->id,
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    assertDatabaseHas(Submission::class, [
        'id' => $submission->id,
        'status' => SubmissionStatus::Approved->value,
        'task_id' => $task->id,
        'submitted_by' => $player->id,
        'discord_thread_id' => '123456789012345678',
        'approved_by' => $approver->id,
    ]);

    expect($submission->fresh()->modifiers()->pluck('modifiers.id')->all())
        ->toEqualCanonicalizing($modifiers->pluck('id')->all());
});

it('does not allow deleting submissions', function () {
    $submission = Submission::factory()->create();

    expect(SubmissionResource::canDelete($submission))->toBeFalse()
        ->and(SubmissionResource::canDeleteAny())->toBeFalse();

    livewire(EditSubmission::class, [
        'record' => $submission->id,
    ])
        ->assertOk()
        ->assertActionDoesNotExist(DeleteAction::class);
});
