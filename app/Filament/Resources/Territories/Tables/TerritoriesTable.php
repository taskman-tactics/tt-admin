<?php

namespace App\Filament\Resources\Territories\Tables;

use App\Filament\Resources\Regions\RegionResource;
use App\Filament\Resources\Territories\Actions\ExportTerritoriesZipBulkAction;
use App\Filament\Resources\Territories\Actions\ExportTerritoryAction;
use App\Models\Territory;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TerritoriesTable {
    public static function configure(Table $table): Table {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('discord_channel_id')
                    ->label('Discord channel ID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('region.name')
                    ->label('Region')
                    ->url(fn (Territory $record): ?string => $record->region
                        ? RegionResource::getUrl('edit', ['record' => $record->region])
                        : null)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('adjacent_territories_count')
                    ->counts('adjacentTerritories')
                    ->label('Adjacent')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('current_hitpoints')
                    ->label('Current Hitpoints')
                    ->numeric(0)
                    ->sortable(),
                TextColumn::make('capturedBy.name')
                    ->label('Holder')
                    ->placeholder('Unheld')
                    ->searchable(),
                TextColumn::make('captured_at')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('last_awarded_points_at')
                    ->label('Last points award')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('last_reinforcement_tick_processed_at')
                    ->label('Last reinforcement tick')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('region_id')
                    ->relationship('region', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ExportTerritoryAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    ExportTerritoriesZipBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
