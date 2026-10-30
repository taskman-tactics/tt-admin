<?php

namespace App\Filament\Resources\Teams\Tables;

use App\Models\Player;
use Deldius\UserField\UserColumn;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TeamsTable {
    public static function configure(Table $table): Table {
        return $table
            ->defaultSort('name')
            ->columns([
                ImageColumn::make('icon_url')
                    ->label('Icon')
                    ->circular(),
                ImageColumn::make('avatar_url')
                    ->label('Avatar')
                    ->circular(),
                ColorColumn::make('color'),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('points')
                    ->numeric(0)
                    ->sortable(),
                TextColumn::make('troops')
                    ->numeric(0)
                    ->sortable(),
                TextColumn::make('discord_section_id')
                    ->label('Discord section')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('tasker_submissions_discord_channel_id')
                    ->label('Tasker submissions channel')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('bank_screenshots_discord_channel_id')
                    ->label('Bank screenshots channel')
                    ->toggleable(isToggledHiddenByDefault: true),
                UserColumn::make('captain')

                    ->label('Captain')
                    ->description(fn (?Player $user): string => $user?->type->getLabel() ?? ''),
                UserColumn::make('lieutenant')
                    ->label('Lieutenant')
                    ->description(fn (?Player $user): string => $user?->type->getLabel() ?? ''),
                UserColumn::make('soldiers')
                    ->label('Soldiers')
                    ->description(fn (?Player $user): string => $user?->type->getLabel() ?? ''),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
