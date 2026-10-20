<?php

namespace App\Filament\Resources\Teams\Tables;

use App\Models\Player;
use Deldius\UserField\UserColumn;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TeamsTable {
    public static function configure(Table $table): Table {
        return $table
            ->defaultSort('name')
            ->columns([
                ColorColumn::make('color'),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('points')
                    ->numeric(0)
                    ->sortable(),
                UserColumn::make('captain')
                    ->label('Captain')
                    ->description(fn (?Player $user): string => $user?->type->getLabel() ?? ''),
                UserColumn::make('lieutenant')
                    ->label('Lieutenant')
                    ->description(fn (?Player $user): string => $user?->type->getLabel() ?? ''),
                UserColumn::make('soldiers')
                    ->label('Soldiers')
                    ->description(fn (?Player $user): string => $user?->type->getLabel() ?? ''),
            ]);
    }
}
