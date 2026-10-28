<?php

namespace App\Filament\Resources\Regions\RelationManagers;

use App\Filament\Resources\Territories\Schemas\TerritoryForm;
use App\Filament\Resources\Territories\TerritoryResource;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class TerritoriesRelationManager extends RelationManager {
    protected static string $relationship = 'territories';

    protected static ?string $recordTitleAttribute = 'name';

    public function form(Schema $schema): Schema {
        return TerritoryForm::configure($schema, includeRegion: false);
    }

    public function table(Table $table): Table {
        return $table
            ->defaultSort('name')
            ->recordUrl(fn (Model $record): string => TerritoryResource::getUrl('edit', ['record' => $record]))
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('discord_channel_id')
                    ->label('Discord channel ID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('current_hitpoints')
                    ->numeric(0)
                    ->sortable(),
                TextColumn::make('capturedBy.name')
                    ->label('Holder')
                    ->placeholder('Unheld'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateDataUsing(function (array $data): array {
                        $data = TerritoryForm::mutateCreateData($data);
                        $data['region_id'] = $this->getOwnerRecord()->getKey();

                        return $data;
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
