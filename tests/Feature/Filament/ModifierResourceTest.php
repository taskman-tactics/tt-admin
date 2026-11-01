<?php

use App\Filament\Resources\Modifiers\Pages\CreateModifier;
use App\Filament\Resources\Modifiers\Pages\EditModifier;
use App\Filament\Resources\Modifiers\Pages\ListModifiers;
use App\Models\Admin;
use App\Models\Modifier;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists modifiers', function () {
    $modifiers = Modifier::factory()->count(3)->create();

    livewire(ListModifiers::class)
        ->assertOk()
        ->assertCanSeeTableRecords($modifiers);
});

it('creates a modifier', function () {
    livewire(CreateModifier::class)
        ->fillForm([
            'label' => 'Double XP',
            'description' => 'Awards double experience for the task.',
            'additional_roll' => '1d20',
            'troops_cost' => 5,
            'impacts_minimum' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseHas(Modifier::class, [
        'label' => 'Double XP',
        'description' => 'Awards double experience for the task.',
        'additional_roll' => '1d20',
        'troops_cost' => 5,
        'impacts_minimum' => true,
    ]);
});

it('updates a modifier', function () {
    $modifier = Modifier::factory()->create();

    livewire(EditModifier::class, [
        'record' => $modifier->id,
    ])
        ->fillForm([
            'label' => 'Elite',
            'description' => 'Completed under elite restrictions.',
            'additional_roll' => '2d6',
            'troops_cost' => 3,
            'impacts_minimum' => false,
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    assertDatabaseHas(Modifier::class, [
        'id' => $modifier->id,
        'label' => 'Elite',
        'description' => 'Completed under elite restrictions.',
        'additional_roll' => '2d6',
        'troops_cost' => 3,
        'impacts_minimum' => false,
    ]);
});

it('deletes a modifier', function () {
    $modifier = Modifier::factory()->create();

    livewire(EditModifier::class, [
        'record' => $modifier->id,
    ])
        ->callAction(DeleteAction::class)
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseMissing(Modifier::class, [
        'id' => $modifier->id,
    ]);
});
