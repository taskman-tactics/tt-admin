<?php

use App\Filament\Resources\BankScreenshotTypes\Pages\CreateBankScreenshotType;
use App\Filament\Resources\BankScreenshotTypes\Pages\EditBankScreenshotType;
use App\Filament\Resources\BankScreenshotTypes\Pages\ListBankScreenshotTypes;
use App\Models\Admin;
use App\Models\BankScreenshot;
use App\Models\BankScreenshotType;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists bank screenshot types', function () {
    $types = BankScreenshotType::factory()->count(3)->create();

    livewire(ListBankScreenshotTypes::class)
        ->assertOk()
        ->assertCanSeeTableRecords($types);
});

it('creates a bank screenshot type', function () {
    livewire(CreateBankScreenshotType::class)
        ->fillForm([
            'name' => 'Herb tab',
            'instructions' => 'Show the herb tab with all slots visible.',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseHas(BankScreenshotType::class, [
        'name' => 'Herb tab',
        'instructions' => 'Show the herb tab with all slots visible.',
    ]);
});

it('updates a bank screenshot type', function () {
    $type = BankScreenshotType::factory()->create();

    livewire(EditBankScreenshotType::class, [
        'record' => $type->id,
    ])
        ->fillForm([
            'name' => 'Rune pouch',
            'instructions' => 'Show the rune pouch contents clearly.',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    assertDatabaseHas(BankScreenshotType::class, [
        'id' => $type->id,
        'name' => 'Rune pouch',
        'instructions' => 'Show the rune pouch contents clearly.',
    ]);
});

it('deletes an unused bank screenshot type', function () {
    $type = BankScreenshotType::factory()->create();

    livewire(EditBankScreenshotType::class, [
        'record' => $type->id,
    ])
        ->callAction(DeleteAction::class)
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseMissing(BankScreenshotType::class, [
        'id' => $type->id,
    ]);
});

it('does not allow deleting a bank screenshot type that has screenshots', function () {
    $type = BankScreenshotType::factory()->create();
    BankScreenshot::factory()->forType($type)->create();

    livewire(EditBankScreenshotType::class, [
        'record' => $type->id,
    ])
        ->assertActionHidden(DeleteAction::class);

    assertDatabaseHas(BankScreenshotType::class, [
        'id' => $type->id,
    ]);
});
