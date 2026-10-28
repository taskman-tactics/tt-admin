<?php

namespace App\Filament\Resources\Territories\RelationManagers;

use App\Filament\Resources\Territories\TerritoryResource;
use App\Models\Territory;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

class AdjacentTerritoriesRelationManager extends RelationManager {
    protected static string $relationship = 'adjacentTerritories';

    protected static ?string $relatedResource = TerritoryResource::class;

    protected static ?string $title = 'Adjacent territories';

    protected static ?string $recordTitleAttribute = 'name';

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
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('region.name')
                    ->label('Region')
                    ->searchable()
                    ->sortable(),
            ])
            ->headerActions([
                AttachAction::make()
                    ->preloadRecordSelect()
                    ->multiple()
                    ->recordSelectOptionsQuery(fn (Builder $query): Builder => $query
                        ->whereKeyNot($this->getOwnerRecord()->getKey())
                        ->orderBy('name'))
                    ->using(function (array $data): void {
                        /** @var Territory $owner */
                        $owner = $this->getOwnerRecord();

                        foreach (Arr::wrap($data['recordId'] ?? []) as $recordId) {
                            $owner->attachAdjacent((int) $recordId);
                        }
                    }),
            ])
            ->recordActions([
                DetachAction::make()
                    ->using(function (Model $record): bool {
                        /** @var Territory $owner */
                        $owner = $this->getOwnerRecord();
                        $owner->detachAdjacent($record instanceof Territory ? $record : (int) $record->getKey());

                        return true;
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make()
                        ->using(function (EloquentCollection|Collection|LazyCollection $records): void {
                            /** @var Territory $owner */
                            $owner = $this->getOwnerRecord();

                            foreach ($records as $record) {
                                $owner->detachAdjacent(
                                    $record instanceof Territory ? $record : (int) $record->getKey(),
                                );
                            }
                        }),
                ]),
            ]);
    }
}
