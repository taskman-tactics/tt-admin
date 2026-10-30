<?php

namespace App\Filament\Resources\Players\Tables;

use App\Enums\PlayerRank;
use App\Enums\PlayerType;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PlayersTable {
    public static function configure(Table $table): Table {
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
                TextColumn::make('team.name')
                    ->label('Team')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('discord_id')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('bank_screenshots_discord_thread_id')
                    ->label('Bank screenshots thread')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                SelectFilter::make('type')
                    ->options(PlayerType::class),
                SelectFilter::make('rank')
                    ->options(PlayerRank::class),
                SelectFilter::make('team_id')
                    ->relationship('team', 'name')
                    ->searchable()
                    ->preload(),
            ]);
    }
}
