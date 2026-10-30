<?php

namespace App\Filament\Resources\Captures\Schemas;

use App\Filament\Resources\Submissions\SubmissionResource;
use App\Filament\Resources\Teams\TeamResource;
use App\Filament\Resources\Territories\TerritoryResource;
use App\Models\Capture;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CaptureInfolist {
    public static function configure(Schema $schema): Schema {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('team.name')
                    ->label('Team')
                    ->url(fn (Capture $record): ?string => $record->team
                        ? TeamResource::getUrl('edit', ['record' => $record->team])
                        : null),
                TextEntry::make('territory.name')
                    ->label('Territory')
                    ->url(fn (Capture $record): ?string => $record->territory
                        ? TerritoryResource::getUrl('edit', ['record' => $record->territory])
                        : null),
                TextEntry::make('points_awarded')
                    ->label('Points awarded'),
                TextEntry::make('submission.id')
                    ->label('Submission')
                    ->url(fn (Capture $record): ?string => $record->submission
                        ? SubmissionResource::getUrl('edit', ['record' => $record->submission])
                        : null),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
