<?php

namespace Tests\Feature;

use App\Filament\Resources\Events\EventResource;
use App\Filament\Widgets\PendingEventsStats;
use App\Models\Admin;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PendingEventsStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_widget_shows_the_pending_count_and_links_to_the_pending_tab(): void
    {
        $this->actingAs(Admin::factory()->create());
        Event::factory()->pendingAttack()->create();
        Event::factory()->pendingCapture()->create();
        Event::factory()->completePoints()->create();

        $url = EventResource::getUrl('index', ['tab' => 'pending']);

        Livewire::test(PendingEventsStats::class)
            ->assertSee('Pending events')
            ->assertSee('2')
            ->assertSeeHtml(e($url));
    }
}
