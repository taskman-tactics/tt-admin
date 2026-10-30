<?php

namespace App\Filament\Resources\TaskerSubmissions\Tables;

use App\Enums\SubmissionStatus;
use App\Enums\TaskTier;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class TaskerSubmissionsTable {
    public static function configure(Table $table): Table {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('tier')
                    ->badge()
                    ->sortable(),
                TextColumn::make('task_name')
                    ->label('Task')
                    ->searchable()
                    ->sortable(),
                IconColumn::make('is_passive')
                    ->label('Passive')
                    ->boolean(),
                TextColumn::make('submittedBy.name')
                    ->label('Submitted by')
                    ->placeholder('—')
                    ->searchable()
                    ->sortable(),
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
                SelectFilter::make('tier')
                    ->options(TaskTier::class),
                TernaryFilter::make('is_passive')
                    ->label('Passive'),
                SelectFilter::make('submitted_by')
                    ->label('Submitted by')
                    ->relationship('submittedBy', 'name')
                    ->searchable()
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
