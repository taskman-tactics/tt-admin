<?php

namespace App\Filament\Resources\TaskerSubmissions;

use App\Filament\Resources\TaskerSubmissions\Pages\EditTaskerSubmission;
use App\Filament\Resources\TaskerSubmissions\Pages\ListTaskerSubmissions;
use App\Filament\Resources\TaskerSubmissions\Schemas\TaskerSubmissionForm;
use App\Filament\Resources\TaskerSubmissions\Tables\TaskerSubmissionsTable;
use App\Models\TaskerSubmission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class TaskerSubmissionResource extends Resource {
    protected static ?string $model = TaskerSubmission::class;

    protected static string|UnitEnum|null $navigationGroup = 'Moderation';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static ?int $navigationSort = 16;

    public static function form(Schema $schema): Schema {
        return TaskerSubmissionForm::configure($schema);
    }

    public static function table(Table $table): Table {
        return TaskerSubmissionsTable::configure($table);
    }

    public static function getGloballySearchableAttributes(): array {
        return [
            'discord_thread_id',
            'task_name',
            'submittedBy.name',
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
            'index' => ListTaskerSubmissions::route('/'),
            'edit' => EditTaskerSubmission::route('/{record}/edit'),
        ];
    }
}
