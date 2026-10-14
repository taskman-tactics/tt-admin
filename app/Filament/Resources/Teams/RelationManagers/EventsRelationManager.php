<?php

namespace App\Filament\Resources\Teams\RelationManagers;

use App\Enums\EventType;
use App\Filament\Resources\Events\Schemas\EventForm;
use App\Models\Event;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class EventsRelationManager extends RelationManager
{
    protected static string $relationship = 'actedEvents';

    protected static ?string $recordTitleAttribute = 'id';

    public function getRelationship(): Relation|Builder
    {
        return parent::getRelationship()->where('type', EventType::Points);
    }

    public function form(Schema $schema): Schema
    {
        return EventForm::configure($schema, EventForm::ContextTeam);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('details.delta')
                    ->label('Delta'),
                TextColumn::make('details.reason')
                    ->label('Reason'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        return EventForm::mutate($data, EventForm::ContextTeam, $this->getOwnerRecord());
                    })
                    ->after(function (Event $record): void {
                        $record->applyPointsDelta();
                    }),
            ]);
    }
}
