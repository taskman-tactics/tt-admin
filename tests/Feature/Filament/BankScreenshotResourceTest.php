<?php

use App\Filament\Resources\BankScreenshots\BankScreenshotResource;
use App\Filament\Resources\BankScreenshots\Pages\EditBankScreenshot;
use App\Filament\Resources\BankScreenshots\Pages\ListBankScreenshots;
use App\Models\Admin;
use App\Models\BankScreenshot;
use App\Models\BankScreenshotType;
use App\Models\Player;
use Filament\Actions\CreateAction;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists bank screenshots', function () {
    $screenshots = BankScreenshot::factory()->count(3)->create();

    livewire(ListBankScreenshots::class)
        ->assertOk()
        ->assertCanSeeTableRecords($screenshots);
});

it('does not allow creating bank screenshots', function () {
    expect(BankScreenshotResource::canCreate())->toBeFalse();

    livewire(ListBankScreenshots::class)
        ->assertOk()
        ->assertActionDoesNotExist(CreateAction::class);
});

it('updates a bank screenshot', function () {
    $screenshot = BankScreenshot::factory()->withoutDiscordMessage()->create();
    $type = BankScreenshotType::factory()->create(['name' => 'Updated type']);
    $player = Player::factory()->create(['name' => 'Updated player']);

    livewire(EditBankScreenshot::class, [
        'record' => $screenshot->id,
    ])
        ->fillForm([
            'type_id' => $type->id,
            'player_id' => $player->id,
            'screenshot_url' => 'https://example.com/bank.png',
            'discord_message_id' => '123456789012345678',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    assertDatabaseHas(BankScreenshot::class, [
        'id' => $screenshot->id,
        'type_id' => $type->id,
        'player_id' => $player->id,
        'screenshot_url' => 'https://example.com/bank.png',
        'discord_message_id' => '123456789012345678',
    ]);
});
