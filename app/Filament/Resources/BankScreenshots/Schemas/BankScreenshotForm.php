<?php

namespace App\Filament\Resources\BankScreenshots\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BankScreenshotForm {
    public static function configure(Schema $schema): Schema {
        return $schema
            ->columns(2)
            ->components([
                Select::make('type_id')
                    ->label('Type')
                    ->relationship('type', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('player_id')
                    ->label('Player')
                    ->relationship('player', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('screenshot_url')
                    ->label('Screenshot URL')
                    ->url()
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                TextInput::make('discord_message_id')
                    ->label('Discord message ID')
                    ->maxLength(255)
                    ->nullable()
                    ->columnSpanFull(),
            ]);
    }
}
