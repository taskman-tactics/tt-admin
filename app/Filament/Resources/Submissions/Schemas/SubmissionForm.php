<?php

namespace App\Filament\Resources\Submissions\Schemas;

use App\Enums\SubmissionStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SubmissionForm {
    public static function configure(Schema $schema): Schema {
        return $schema
            ->columns(2)
            ->components([
                Select::make('status')
                    ->options(SubmissionStatus::class)
                    ->required(),
                Select::make('task_id')
                    ->label('Task')
                    ->relationship('task', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('submitted_by')
                    ->label('Submitted by')
                    ->relationship('submittedBy', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),
                TextInput::make('discord_thread_id')
                    ->label('Discord thread ID')
                    ->maxLength(255)
                    ->nullable(),
                Select::make('modifiers')
                    ->relationship('modifiers', 'label')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->columnSpanFull(),
                DateTimePicker::make('approved_at')
                    ->nullable(),
                Select::make('approved_by')
                    ->label('Approved by')
                    ->relationship('approvedBy', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),
            ]);
    }
}
