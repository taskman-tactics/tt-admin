<?php

namespace App\Filament\Resources\Modifiers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ModifiersTable {
    public static function configure(Table $table): Table {
        return $table
            ->defaultSort('label')
            ->columns([
                TextColumn::make('label')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->limit(60)
                    ->tooltip(fn (?string $state): ?string => $state)
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('additional_roll')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('troops_cost')
                    ->label('Troops cost')
                    ->sortable()
                    ->toggleable(),
                IconColumn::make('impacts_minimum')
                    ->label('Impacts minimum')
                    ->boolean()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('submissions_count')
                    ->counts('submissions')
                    ->label('Submissions')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
