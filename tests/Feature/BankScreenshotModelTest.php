<?php

use App\Models\BankScreenshot;
use App\Models\BankScreenshotType;
use App\Models\Player;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates bank screenshot types and screenshots via factories', function () {
    $type = BankScreenshotType::factory()->create([
        'name' => 'Herb tab',
        'instructions' => 'Show herbs.',
    ]);
    $player = Player::factory()->create([
        'bank_screenshots_discord_thread_id' => '111222333444555666',
    ]);
    $team = $player->team;
    $team->update(['bank_screenshots_discord_channel_id' => '999888777666555444']);

    $screenshot = BankScreenshot::factory()
        ->forType($type)
        ->forPlayer($player)
        ->withoutDiscordMessage()
        ->create([
            'screenshot_url' => 'https://example.com/shot.png',
        ]);

    expect($screenshot->type->is($type))->toBeTrue()
        ->and($screenshot->player->is($player))->toBeTrue()
        ->and($screenshot->discord_message_id)->toBeNull()
        ->and($player->fresh()->bank_screenshots_discord_thread_id)->toBe('111222333444555666')
        ->and($team->fresh()->bank_screenshots_discord_channel_id)->toBe('999888777666555444')
        ->and($type->bankScreenshots)->toHaveCount(1)
        ->and($player->bankScreenshots)->toHaveCount(1);
});

it('restricts deleting a bank screenshot type that still has screenshots', function () {
    $type = BankScreenshotType::factory()->create();
    BankScreenshot::factory()->forType($type)->create();

    expect(fn () => $type->delete())->toThrow(QueryException::class);

    expect(BankScreenshotType::query()->whereKey($type->id)->exists())->toBeTrue();
});

it('allows multiple bank screenshots of the same type for one player', function () {
    $type = BankScreenshotType::factory()->create();
    $player = Player::factory()->create();

    BankScreenshot::factory()->count(2)->forType($type)->forPlayer($player)->create();

    expect(BankScreenshot::query()->where('type_id', $type->id)->where('player_id', $player->id)->count())->toBe(2);
});
