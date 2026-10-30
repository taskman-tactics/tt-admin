<?php

namespace App\Filament\Resources\GameEvents;

use App\Filament\Resources\GameEvents\Pages\ListGameEvents;
use App\Filament\Resources\GameEvents\Pages\ViewGameEvent;
use App\Filament\Resources\GameEvents\Schemas\GameEventInfolist;
use App\Filament\Resources\GameEvents\Tables\GameEventsTable;
use App\Models\GameEvent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class GameEventResource extends Resource {
    protected static ?string $model = GameEvent::class;

    protected static string|UnitEnum|null $navigationGroup = 'Moderation';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBolt;

    protected static ?int $navigationSort = 25;

    protected static ?string $recordTitleAttribute = 'event';

    public static function infolist(Schema $schema): Schema {
        return GameEventInfolist::configure($schema);
    }

    public static function table(Table $table): Table {
        return GameEventsTable::configure($table);
    }

    public static function canCreate(): bool {
        return false;
    }

    public static function canEdit(Model $record): bool {
        return false;
    }

    public static function canDelete(Model $record): bool {
        return false;
    }

    public static function getPages(): array {
        return [
            'index' => ListGameEvents::route('/'),
            'view' => ViewGameEvent::route('/{record}'),
        ];
    }
}
