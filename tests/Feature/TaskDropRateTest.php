<?php

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('exposes drop_rate as the numerator divided by the denominator', function () {
    $task = Task::factory()->create([
        'drop_rate_numerator' => 1,
        'drop_rate_denominator' => 150.5,
    ]);

    expect($task->drop_rate)->toBe(1 / 150.5);
});
