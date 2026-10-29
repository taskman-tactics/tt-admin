<?php

namespace App\Filament\Resources\Submissions\Tables;

use App\Enums\SubmissionStatus;
use App\Filament\Resources\Tasks\TaskResource;
use App\Models\Submission;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SubmissionsTable {
    public static function configure(Table $table): Table {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('task.name')
                    ->label('Task')
                    ->url(fn (Submission $record): ?string => $record->task
                        ? TaskResource::getUrl('edit', ['record' => $record->task])
                        : null)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('submittedBy.name')
                    ->label('Submitted by')
                    ->placeholder('—')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('modifiers.label')
                    ->badge()
                    ->toggleable(),
                TextColumn::make('discord_thread_id')
                    ->label('Discord thread')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('approvedBy.name')
                    ->label('Approved by')
                    ->placeholder('—')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('approved_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(SubmissionStatus::class),
                SelectFilter::make('task_id')
                    ->label('Task')
                    ->relationship('task', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('submitted_by')
                    ->label('Submitted by')
                    ->relationship('submittedBy', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('modifiers')
                    ->relationship('modifiers', 'label')
                    ->multiple()
                    ->preload(),
                SelectFilter::make('approved_by')
                    ->label('Approved by')
                    ->relationship('approvedBy', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
