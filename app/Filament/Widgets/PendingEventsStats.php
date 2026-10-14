<?php

namespace App\Filament\Widgets;

use App\Enums\EventStatus;
use App\Filament\Resources\Events\EventResource;
use App\Models\Event;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PendingEventsStats extends StatsOverviewWidget
{
    protected static ?int $sort = -1;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        return [
            Stat::make(
                'Pending events',
                Event::query()->where('status', EventStatus::Pending)->count(),
            )
                ->description('Awaiting approval')
                ->color('warning')
                ->icon(Heroicon::Clock)
                ->url(EventResource::getUrl('index', ['tab' => 'pending'])),
        ];
    }
}
