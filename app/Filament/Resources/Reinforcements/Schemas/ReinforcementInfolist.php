<?php

namespace App\Filament\Resources\Reinforcements\Schemas;

use App\Filament\Resources\Players\PlayerResource;
use App\Filament\Resources\Teams\TeamResource;
use App\Filament\Resources\Territories\TerritoryResource;
use App\Models\Reinforcement;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ReinforcementInfolist {
    public static function configure(Schema $schema): Schema {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('team.name')
                    ->label('Team')
                    ->url(fn (Reinforcement $record): ?string => $record->team
                        ? TeamResource::getUrl('edit', ['record' => $record->team])
                        : null),
                TextEntry::make('territory.name')
                    ->label('Territory')
                    ->url(fn (Reinforcement $record): ?string => $record->territory
                        ? TerritoryResource::getUrl('edit', ['record' => $record->territory])
                        : null),
                TextEntry::make('size'),
                TextEntry::make('troops'),
                TextEntry::make('dispatchedBy.name')
                    ->label('Dispatched by')
                    ->url(fn (Reinforcement $record): ?string => $record->dispatchedBy
                        ? PlayerResource::getUrl('edit', ['record' => $record->dispatchedBy])
                        : null),
                TextEntry::make('arrives_at')
                    ->dateTime(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
