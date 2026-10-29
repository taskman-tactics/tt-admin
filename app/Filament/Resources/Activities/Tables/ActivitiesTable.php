<?php

namespace App\Filament\Resources\Activities\Tables;

use App\Filament\Resources\Territories\TerritoryResource;
use App\Models\Activity;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivitiesTable {
    public static function configure(Table $table): Table {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('territory.name')
                    ->label('Territory')
                    ->url(fn (Activity $record): ?string => $record->territory
                        ? TerritoryResource::getUrl('edit', ['record' => $record->territory])
                        : null)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('kph')
                    ->label('KPH')
                    ->numeric(0)
                    ->sortable(),
                TextColumn::make('notes')
                    ->limit(40)
                    ->tooltip(fn (?string $state): ?string => $state)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('territory_id')
                    ->relationship('territory', 'name')
                    ->searchable()
                    ->preload(),
            ]);
    }
}
