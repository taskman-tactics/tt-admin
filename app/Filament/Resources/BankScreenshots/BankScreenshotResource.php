<?php

namespace App\Filament\Resources\BankScreenshots;

use App\Filament\Resources\BankScreenshots\Pages\EditBankScreenshot;
use App\Filament\Resources\BankScreenshots\Pages\ListBankScreenshots;
use App\Filament\Resources\BankScreenshots\Schemas\BankScreenshotForm;
use App\Filament\Resources\BankScreenshots\Tables\BankScreenshotsTable;
use App\Models\BankScreenshot;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class BankScreenshotResource extends Resource {
    protected static ?string $model = BankScreenshot::class;

    protected static string|UnitEnum|null $navigationGroup = 'Moderation';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?int $navigationSort = 18;

    public static function form(Schema $schema): Schema {
        return BankScreenshotForm::configure($schema);
    }

    public static function table(Table $table): Table {
        return BankScreenshotsTable::configure($table);
    }

    public static function getGloballySearchableAttributes(): array {
        return [
            'discord_message_id',
            'screenshot_url',
            'type.name',
            'player.name',
        ];
    }

    public static function canCreate(): bool {
        return false;
    }

    public static function canDelete(Model $record): bool {
        return false;
    }

    public static function canDeleteAny(): bool {
        return false;
    }

    public static function getPages(): array {
        return [
            'index' => ListBankScreenshots::route('/'),
            'edit' => EditBankScreenshot::route('/{record}/edit'),
        ];
    }
}
