<?php

namespace App\Filament\Resources\Submissions;

use App\Filament\Resources\Submissions\Pages\EditSubmission;
use App\Filament\Resources\Submissions\Pages\ListSubmissions;
use App\Filament\Resources\Submissions\Schemas\SubmissionForm;
use App\Filament\Resources\Submissions\Tables\SubmissionsTable;
use App\Models\Submission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class SubmissionResource extends Resource {
    protected static ?string $model = Submission::class;

    protected static string|UnitEnum|null $navigationGroup = 'Moderation';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentCheck;

    protected static ?int $navigationSort = 15;

    public static function form(Schema $schema): Schema {
        return SubmissionForm::configure($schema);
    }

    public static function table(Table $table): Table {
        return SubmissionsTable::configure($table);
    }

    public static function getGloballySearchableAttributes(): array {
        return [
            'discord_thread_id',
            'task.name',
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
            'index' => ListSubmissions::route('/'),
            'edit' => EditSubmission::route('/{record}/edit'),
        ];
    }
}
