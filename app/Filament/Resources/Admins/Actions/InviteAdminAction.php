<?php

namespace App\Filament\Resources\Admins\Actions;

use App\Models\Admin;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Password;

class InviteAdminAction {
    public static function make(string $name = 'invite'): Action {
        return Action::make($name)
            ->label('Invite')
            ->icon(Heroicon::OutlinedEnvelope)
            ->modalHeading('Invite admin')
            ->modalDescription('Enter an email address to send a password reset link so they can set their password and log in.')
            ->modalSubmitActionLabel('Send invite')
            ->fillForm(fn (Admin $record): array => [
                'email' => $record->email,
            ])
            ->schema([
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(table: Admin::class, ignoreRecord: true),
            ])
            ->action(function (array $data, Admin $record, Action $action): void {
                $record->update([
                    'email' => $data['email'],
                ]);

                $status = Password::sendResetLink([
                    'email' => $data['email'],
                ]);

                if ($status !== Password::ResetLinkSent) {
                    Notification::make()
                        ->title(__($status))
                        ->danger()
                        ->send();

                    $action->halt();
                }
            })
            ->successNotificationTitle('Invitation sent');
    }
}
