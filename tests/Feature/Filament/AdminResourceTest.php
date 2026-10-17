<?php

use App\Filament\Resources\Admins\Pages\ListAdmins;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
