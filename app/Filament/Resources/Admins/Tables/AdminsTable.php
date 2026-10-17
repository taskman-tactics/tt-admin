<?php

namespace App\Filament\Resources\Admins\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AdminsTable {
    public static function configure(Table $table): Table {
        return $table
            ->defaultSort('name')
            ->columns([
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
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ]);
    }
}
