<?php

namespace App\Filament\Resources\BankScreenshotTypes;

use App\Filament\Resources\BankScreenshotTypes\Pages\CreateBankScreenshotType;
use App\Filament\Resources\BankScreenshotTypes\Pages\EditBankScreenshotType;
use App\Filament\Resources\BankScreenshotTypes\Pages\ListBankScreenshotTypes;
use App\Filament\Resources\BankScreenshotTypes\Schemas\BankScreenshotTypeForm;
use App\Filament\Resources\BankScreenshotTypes\Tables\BankScreenshotTypesTable;
use App\Models\BankScreenshotType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class BankScreenshotTypeResource extends Resource {
    protected static ?string $model = BankScreenshotType::class;

    protected static string|UnitEnum|null $navigationGroup = 'Moderation';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 17;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema {
        return BankScreenshotTypeForm::configure($schema);
    }

    public static function table(Table $table): Table {
        return BankScreenshotTypesTable::configure($table);
    }

    public static function getGloballySearchableAttributes(): array {
        return ['name', 'instructions'];
    }

    public static function canDelete(Model $record): bool {
        return $record->bankScreenshots()->doesntExist();
    }

    public static function getPages(): array {
        return [
            'index' => ListBankScreenshotTypes::route('/'),
            'create' => CreateBankScreenshotType::route('/create'),
            'edit' => EditBankScreenshotType::route('/{record}/edit'),
        ];
    }
}
