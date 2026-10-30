<?php

namespace App\Filament\Resources\Captures\Tables;

use App\Filament\Resources\Submissions\SubmissionResource;
use App\Filament\Resources\Teams\TeamResource;
use App\Filament\Resources\Territories\TerritoryResource;
use App\Models\Capture;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CapturesTable {
    public static function configure(Table $table): Table {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('team.name')
                    ->label('Team')
                    ->url(fn (Capture $record): ?string => $record->team
                        ? TeamResource::getUrl('edit', ['record' => $record->team])
                        : null)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('territory.name')
                    ->label('Territory')
                    ->url(fn (Capture $record): ?string => $record->territory
                        ? TerritoryResource::getUrl('edit', ['record' => $record->territory])
                        : null)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('points_awarded')
                    ->label('Points')
                    ->sortable(),
                TextColumn::make('submission.id')
                    ->label('Submission')
                    ->url(fn (Capture $record): ?string => $record->submission
                        ? SubmissionResource::getUrl('edit', ['record' => $record->submission])
                        : null)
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
