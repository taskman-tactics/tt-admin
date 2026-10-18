<?php

use App\Filament\Resources\Admins\Pages\ListAdmins;
use App\Models\Admin;
use Filament\Actions\Testing\TestAction;
use Filament\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists admins', function () {
    $admins = Admin::factory()->count(3)->create();

    livewire(ListAdmins::class)
        ->assertOk()
        ->assertCanSeeTableRecords($admins)
        ->assertTableColumnExists('avatar_url')
        ->assertTableColumnExists('discord_user_id');
});

it('creates admins with an online avatar url', function () {
    $admin = Admin::factory()->create();

    expect($admin->avatar_url)
        ->toStartWith('https://ui-avatars.com/api/?name=');
});

it('searches admins by discord user id', function () {
    $matchingAdmin = Admin::factory()->create([
        'discord_user_id' => '111111111111111111',
    ]);
    $otherAdmin = Admin::factory()->create([
        'discord_user_id' => '222222222222222222',
    ]);

    livewire(ListAdmins::class)
        ->searchTable('111111111111111111')
        ->assertCanSeeTableRecords([$matchingAdmin])
        ->assertCanNotSeeTableRecords([$otherAdmin]);
});

it('invites an admin by setting their email and sending a password reset', function () {
    Notification::fake();

    $admin = Admin::factory()->withoutEmail()->create();

    livewire(ListAdmins::class)
        ->callAction(TestAction::make('invite')->table($admin), [
            'email' => 'invited@example.com',
        ])
        ->assertHasNoActionErrors()
        ->assertNotified();

    assertDatabaseHas(Admin::class, [
        'id' => $admin->id,
        'email' => 'invited@example.com',
    ]);

    Notification::assertSentTo(
        $admin->fresh(),
        ResetPassword::class,
        function (ResetPassword $notification) use ($admin): bool {
            return str_contains($notification->url, '/password-reset/reset')
                && str_contains($notification->url, 'email='.urlencode($admin->fresh()->email));
        },
    );
});

it('validates the invite email is unique', function () {
    Admin::factory()->create([
        'email' => 'taken@example.com',
    ]);
    $admin = Admin::factory()->withoutEmail()->create();

    livewire(ListAdmins::class)
        ->callAction(TestAction::make('invite')->table($admin), [
            'email' => 'taken@example.com',
        ])
        ->assertHasActionErrors(['email']);
});
