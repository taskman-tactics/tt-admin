<?php

namespace App\Filament\Resources\Reinforcements;

use App\Filament\Resources\Reinforcements\Pages\EditReinforcement;
use App\Filament\Resources\Reinforcements\Pages\ListReinforcements;
use App\Filament\Resources\Reinforcements\Pages\ViewReinforcement;
use App\Filament\Resources\Reinforcements\Schemas\ReinforcementForm;
use App\Filament\Resources\Reinforcements\Schemas\ReinforcementInfolist;
use App\Filament\Resources\Reinforcements\Tables\ReinforcementsTable;
use App\Models\Reinforcement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class ReinforcementResource extends Resource {
    protected static ?string $model = Reinforcement::class;

    protected static string|UnitEnum|null $navigationGroup = 'Moderation';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static ?int $navigationSort = 25;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema {
        return ReinforcementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema {
        return ReinforcementInfolist::configure($schema);
    }

    public static function table(Table $table): Table {
        return ReinforcementsTable::configure($table);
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
            'index' => ListReinforcements::route('/'),
            'view' => ViewReinforcement::route('/{record}'),
            'edit' => EditReinforcement::route('/{record}/edit'),
        ];
    }
}
