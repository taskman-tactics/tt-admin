<?php

namespace App\Filament\Resources\Events\Tables;

use App\Enums\EventStatus;
use App\Enums\EventType;
use App\Filament\Resources\Events\Actions\ApproveEventAction;
use App\Filament\Resources\Events\Actions\CancelEventAction;
use App\Models\Event;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['actor', 'target', 'task', 'approver']))
            ->columns([
                TextColumn::make('id')
                    ->sortable(),
                TextColumn::make('type')
                    ->badge(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('actor')
                    ->state(fn (Event $record): ?string => $record->actor?->name),
                TextColumn::make('target')
                    ->state(fn (Event $record): ?string => $record->target?->name),
                TextColumn::make('task.name')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('approver.name')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options(EventType::class),
                SelectFilter::make('status')
                    ->options(EventStatus::class),
            ])
            ->recordActions([
                ApproveEventAction::make(),
                CancelEventAction::make(),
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
