<?php

namespace App\Filament\Resources\Tasks\Tables;

use App\Enums\DropTable;
use App\Enums\TaskStrategy;
use App\Filament\Resources\Activities\ActivityResource;
use App\Models\Task;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;

class TasksTable {
    public static function configure(Table $table): Table {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('activity.name')
                    ->label('Activity')
                    ->url(fn (Task $record): ?string => $record->activity
                        ? ActivityResource::getUrl('edit', ['record' => $record->activity])
                        : null)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('drop_table')
                    ->badge(),
                TextColumn::make('drop_rate')
                    ->label('Drop rate')
                    ->state(fn (Task $record): string => "{$record->drop_rate_numerator} / {$record->drop_rate_denominator}")
                    ->icon(Heroicon::InformationCircle)
                    ->iconPosition(IconPosition::After)
                    ->iconColor('gray')
                    ->tooltip(fn (Task $record): string => Number::percentage(
                        $record->drop_rate * 100,
                        maxPrecision: 3,
                    ))
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        $direction = $direction === 'desc' ? 'desc' : 'asc';

                        return $query->orderByRaw(
                            "drop_rate_numerator / drop_rate_denominator {$direction}",
                        );
                    }),
                TextColumn::make('attack_roll')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('strategy')
                    ->badge(),
                TextColumn::make('notes')
                    ->limit(40)
                    ->tooltip(fn (?string $state): ?string => $state)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('activity_id')
                    ->relationship('activity', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('strategy')
                    ->options(TaskStrategy::class),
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
