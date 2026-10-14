<?php

namespace App\Filament\Resources\Events\Actions;

use App\Enums\EventStatus;
use App\Models\Admin;
use App\Models\Event;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;

class ApproveEventAction
{
    public static function make(): Action
    {
        return Action::make('approve')
            ->label('Approve')
            ->icon(Heroicon::Check)
            ->color('success')
            ->visible(fn (Event $record): bool => $record->status === EventStatus::Pending)
            ->requiresConfirmation()
            ->modalHeading('Approve this event?')
            ->action(function (Event $record): void {
                $admin = auth()->user();

                if (! $admin instanceof Admin) {
                    return;
                }

                $ok = DB::transaction(fn (): bool => $record->approve($admin));

                if (! $ok) {
                    Notification::make()
                        ->danger()
                        ->title('Capture not applied; territory hitpoints are not 0.')
                        ->send();

                    return;
                }

                Notification::make()
                    ->success()
                    ->title('Event approved.')
                    ->send();
            });
    }
}
