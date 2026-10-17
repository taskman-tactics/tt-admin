<?php

use App\Filament\Resources\Teams\Pages\ListTeams;
use App\Models\Admin;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(Admin::factory()->create());
});

it('lists teams', function () {
    $teams = Team::factory()->count(3)->create();

    livewire(ListTeams::class)
        ->assertOk()
        ->assertCanSeeTableRecords($teams)
        ->assertTableColumnExists('color');
});
