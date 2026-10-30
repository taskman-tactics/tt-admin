<?php

namespace App\Filament\Resources\Captures;

use App\Filament\Resources\Captures\Pages\ListCaptures;
use App\Filament\Resources\Captures\Pages\ViewCapture;
use App\Filament\Resources\Captures\Schemas\CaptureInfolist;
use App\Filament\Resources\Captures\Tables\CapturesTable;
use App\Models\Capture;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class CaptureResource extends Resource {
    protected static ?string $model = Capture::class;

    protected static string|UnitEnum|null $navigationGroup = 'Moderation';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected static ?int $navigationSort = 24;

    protected static ?string $recordTitleAttribute = 'id';

    public static function infolist(Schema $schema): Schema {
        return CaptureInfolist::configure($schema);
    }

    public static function table(Table $table): Table {
        return CapturesTable::configure($table);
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
            'index' => ListCaptures::route('/'),
            'view' => ViewCapture::route('/{record}'),
        ];
    }
}
