<?php

namespace App\Filament\Resources\Activities\RelationManagers;

use App\Filament\Resources\Tasks\Schemas\TaskForm;
use App\Filament\Resources\Tasks\TaskResource;
use App\Models\Task;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;

class TasksRelationManager extends RelationManager {
    protected static string $relationship = 'tasks';

    protected static ?string $recordTitleAttribute = 'name';

    public function form(Schema $schema): Schema {
        return TaskForm::configure($schema, includeActivity: false);
    }

    public function table(Table $table): Table {
        return $table
            ->defaultSort('name')
            ->recordUrl(fn (Model $record): string => TaskResource::getUrl('edit', ['record' => $record]))
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('strategy')
                    ->badge(),
                TextColumn::make('drop_table')
                    ->badge(),
                TextColumn::make('drop_rate')
                    ->label('Drop rate')
                    ->state(fn (Task $record): string => "{$record->drop_rate_numerator} / {$record->drop_rate_denominator}")
                    ->icon(Heroicon::InformationCircle)
                    ->iconPosition(IconPosition::After)
                    ->iconColor('gray')
                    ->tooltip(fn (Task $record): string => Number::percentage(
                        $record->drop_rate * 100,
                        maxPrecision: 6,
                    )),
                TextColumn::make('attack_roll')
                    ->toggleable(),
                TextColumn::make('notes')
                    ->limit(40)
                    ->tooltip(fn (?string $state): ?string => $state)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateDataUsing(function (array $data): array {
                        $data['activity_id'] = $this->getOwnerRecord()->getKey();

                        return $data;
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
