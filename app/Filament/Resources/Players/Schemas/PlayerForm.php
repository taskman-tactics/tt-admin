<?php

namespace App\Filament\Resources\Players\Schemas;

use App\Enums\PlayerType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PlayerForm
{
    public static function configure(Schema $schema, bool $includeTeam = true): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Select::make('team_id')
                    ->label('Team')
                    ->relationship('team', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->visible($includeTeam),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Select::make('type')
                    ->options(PlayerType::class)
                    ->required(),
                TextInput::make('discord_id')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
            ]);
    }
}
