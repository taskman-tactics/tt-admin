<?php

namespace App\Filament\Resources\Dinks\Tables;

use App\Enums\AccountType;
use App\Enums\DinkStatus;
use App\Enums\DinkType;
use App\Filament\Resources\Dinks\Actions\PreviewDinkImageAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DinksTable {
    public static function configure(Table $table): Table {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Image')
                    ->disk('dink')
                    ->checkFileExistence(false)
                    ->imageHeight(40)
                    ->square()
                    ->placeholder('—')
                    ->action(PreviewDinkImageAction::make()),
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('type')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('player_name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('account_type')
                    ->badge()
                    ->toggleable(),
                TextColumn::make('content')
                    ->limit(40)
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('world')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
                IconColumn::make('seasonal_world')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('clan_name')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('group_iron_clan_name')
                    ->label('GIM clan')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('discord_user_name')
                    ->label('Discord')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('discord_user_id')
                    ->label('Discord ID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('region_id')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('dink_account_hash')
                    ->label('Account hash')
                    ->limit(12)
                    ->toggleable(isToggledHiddenByDefault: true),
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
                    ->options(DinkStatus::class),
                SelectFilter::make('type')
                    ->options(DinkType::class),
                SelectFilter::make('account_type')
                    ->options(AccountType::class),
                TernaryFilter::make('seasonal_world'),
                TernaryFilter::make('has_image')
                    ->label('Has image')
                    ->queries(
                        true: fn (Builder $query): Builder => $query->whereNotNull('image_path'),
                        false: fn (Builder $query): Builder => $query->whereNull('image_path'),
                    ),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
