<?php

namespace App\Filament\Resources\TaskerSubmissions\Schemas;

use App\Enums\SubmissionStatus;
use App\Enums\TaskTier;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TaskerSubmissionForm {
    public static function configure(Schema $schema): Schema {
        return $schema
            ->columns(2)
            ->components([
                Select::make('status')
                    ->options(SubmissionStatus::class)
                    ->required(),
                Select::make('tier')
                    ->options(TaskTier::class)
                    ->required(),
                TextInput::make('task_name')
                    ->label('Task name')
                    ->required()
                    ->maxLength(255),
                Checkbox::make('is_passive')
                    ->label('Passive'),
                TextInput::make('screenshot_url')
                    ->label('Screenshot URL')
                    ->url()
                    ->maxLength(255)
                    ->nullable()
                    ->columnSpanFull(),
                Textarea::make('notes')
                    ->nullable()
                    ->columnSpanFull(),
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
