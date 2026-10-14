<?php

namespace App\Filament\Resources\Tasks\Tables;

use App\Enums\DropTable;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TasksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('activity.name')
                    ->label('Activity')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('drop_table')
                    ->badge(),
                TextColumn::make('drop_rate')
                    ->numeric(9)
                    ->sortable(),
                TextColumn::make('attack_roll')
                    ->searchable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('activity_id')
                    ->relationship('activity', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('drop_table')
                    ->options(DropTable::class),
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
