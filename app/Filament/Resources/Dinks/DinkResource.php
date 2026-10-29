<?php

namespace App\Filament\Resources\Dinks;

use App\Filament\Resources\Dinks\Pages\ListDinks;
use App\Filament\Resources\Dinks\Pages\ViewDink;
use App\Filament\Resources\Dinks\Schemas\DinkInfolist;
use App\Filament\Resources\Dinks\Tables\DinksTable;
use App\Models\Dink;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class DinkResource extends Resource {
    protected static ?string $model = Dink::class;

    protected static string|UnitEnum|null $navigationGroup = 'Moderation';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?int $navigationSort = 20;

    protected static ?string $recordTitleAttribute = 'player_name';

    public static function infolist(Schema $schema): Schema {
        return DinkInfolist::configure($schema);
    }

    public static function table(Table $table): Table {
        return DinksTable::configure($table);
    }

    public static function getGloballySearchableAttributes(): array {
        return [
            'player_name',
            'content',
            'clan_name',
            'discord_user_name',
            'discord_user_id',
        ];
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
            'index' => ListDinks::route('/'),
            'view' => ViewDink::route('/{record}'),
        ];
    }
}
