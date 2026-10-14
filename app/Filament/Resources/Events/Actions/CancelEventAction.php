<?php

namespace App\Filament\Resources\Events\Actions;

use App\Enums\EventStatus;
use App\Models\Event;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

class CancelEventAction
{
    public static function make(): Action
    {
        return Action::make('cancel')
            ->label('Cancel')
            ->icon(Heroicon::XMark)
            ->color('danger')
            ->visible(fn (Event $record): bool => $record->status === EventStatus::Pending)
            ->requiresConfirmation()
            ->modalHeading('Cancel this pending event? It will never count.')
            ->action(function (Event $record): void {
                $record->cancel();

                Notification::make()
                    ->success()
                    ->title('Event cancelled.')
                    ->send();
            });
    }
}
