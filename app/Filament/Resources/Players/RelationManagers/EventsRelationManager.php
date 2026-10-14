<?php

namespace App\Filament\Resources\Players\RelationManagers;

use App\Enums\PlayerType;
use App\Filament\Resources\Events\Actions\ApproveEventAction;
use App\Filament\Resources\Events\Actions\CancelEventAction;
use App\Filament\Resources\Events\Schemas\EventForm;
use App\Models\Event;
use App\Models\Player;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventsRelationManager extends RelationManager
{
    protected static string $relationship = 'events';

    protected static ?string $recordTitleAttribute = 'id';

    public function form(Schema $schema): Schema
    {
        return EventForm::configure($schema, EventForm::ContextPlayer);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('type')
                    ->badge(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('target')
                    ->state(fn (Event $record): ?string => $record->target?->name),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->visible(function (): bool {
                        $owner = $this->getOwnerRecord();

                        return $owner instanceof Player && $owner->type === PlayerType::Contestant;
                    })
                    ->mutateFormDataUsing(function (array $data): array {
                        return EventForm::mutate($data, EventForm::ContextPlayer, $this->getOwnerRecord());
                    }),
            ])
            ->recordActions([
                ApproveEventAction::make(),
                CancelEventAction::make(),
                EditAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        return EventForm::mutate($data, EventForm::ContextPlayer, $this->getOwnerRecord());
                    }),
                DeleteAction::make(),
            ]);
    }
}
