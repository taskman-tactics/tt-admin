<?php

namespace App\Filament\Resources\Teams\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PlayersRelationManager extends RelationManager {
    protected static string $relationship = 'players';

    protected static ?string $recordTitleAttribute = 'name';

    public function table(Table $table): Table {
        return $table
            ->defaultSort('name')
            ->columns([
                ImageColumn::make('avatar_url')
                    ->label('Avatar')
                    ->circular()
                    ->imageHeight(40),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->badge(),
                TextColumn::make('rank')
                    ->badge(),
                TextColumn::make('discord_id')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('bank_screenshots_discord_thread_id')
                    ->label('Bank screenshots thread')
                    ->toggleable(isToggledHiddenByDefault: true),
            ]);
    }
}
