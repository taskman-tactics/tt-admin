<?php

namespace App\Filament\Resources\Reinforcements\Tables;

use App\Filament\Resources\Players\PlayerResource;
use App\Filament\Resources\Teams\TeamResource;
use App\Filament\Resources\Territories\TerritoryResource;
use App\Models\Reinforcement;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReinforcementsTable {
    public static function configure(Table $table): Table {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('team.name')
                    ->label('Team')
                    ->url(fn (Reinforcement $record): ?string => $record->team
                        ? TeamResource::getUrl('edit', ['record' => $record->team])
                        : null)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('territory.name')
                    ->label('Territory')
                    ->url(fn (Reinforcement $record): ?string => $record->territory
                        ? TerritoryResource::getUrl('edit', ['record' => $record->territory])
                        : null)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('size')
                    ->sortable(),
                TextColumn::make('troops')
                    ->sortable(),
                TextColumn::make('dispatchedBy.name')
                    ->label('Dispatched by')
                    ->url(fn (Reinforcement $record): ?string => $record->dispatchedBy
                        ? PlayerResource::getUrl('edit', ['record' => $record->dispatchedBy])
                        : null)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('arrives_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
