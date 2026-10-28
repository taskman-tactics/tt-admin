<?php

namespace App\Filament\Resources\Territories\RelationManagers;

use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Activities\Schemas\ActivityForm;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ActivitiesRelationManager extends RelationManager {
    protected static string $relationship = 'activities';

    protected static ?string $recordTitleAttribute = 'name';

    public function form(Schema $schema): Schema {
        return ActivityForm::configure($schema, includeTerritory: false);
    }

    public function table(Table $table): Table {
        return $table
            ->defaultSort('name')
            ->recordUrl(fn (Model $record): string => ActivityResource::getUrl('edit', ['record' => $record]))
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('kph')
                    ->label('KPH')
                    ->numeric(0)
                    ->sortable(),
                TextColumn::make('notes')
                    ->limit(40)
                    ->tooltip(fn (?string $state): ?string => $state)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateDataUsing(function (array $data): array {
                        $data['territory_id'] = $this->getOwnerRecord()->getKey();

                        return $data;
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
