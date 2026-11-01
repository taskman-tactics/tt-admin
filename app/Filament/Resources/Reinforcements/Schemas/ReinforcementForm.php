<?php

namespace App\Filament\Resources\Reinforcements\Schemas;

use App\Enums\ReinforcementStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ReinforcementForm {
    public static function configure(Schema $schema): Schema {
        return $schema
            ->columns(2)
            ->components([
                Select::make('status')
                    ->options(ReinforcementStatus::class)
                    ->required(),
                Select::make('team_id')
                    ->label('Team')
                    ->relationship('team', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('territory_id')
                    ->label('Territory')
                    ->relationship('territory', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('size')
                    ->numeric()
                    ->minValue(1)
                    ->required(),
                TextInput::make('troops')
                    ->numeric()
                    ->minValue(0)
                    ->required(),
                Select::make('dispatched_by')
                    ->label('Dispatched by')
                    ->relationship('dispatchedBy', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                DateTimePicker::make('arrives_at')
                    ->required(),
            ]);
    }
}
