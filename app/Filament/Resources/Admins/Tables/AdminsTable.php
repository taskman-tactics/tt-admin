<?php

namespace App\Filament\Resources\Admins\Tables;

use App\Filament\Resources\Admins\Actions\InviteAdminAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AdminsTable {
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
                TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('discord_user_id')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable()
                    ->toggleable(),
            ])
            ->recordActions([
                InviteAdminAction::make(),
            ]);
    }
}
