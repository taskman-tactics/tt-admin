<?php

namespace App\Filament\Resources\Territories\Actions;

use App\Filament\Resources\Territories\Export\TerritoryMtsExporter;
use App\Models\Territory;
use Filament\Actions\BulkAction;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class ExportTerritoriesZipBulkAction {
    public static function make(string $name = 'export'): BulkAction {
        return BulkAction::make($name)
            ->label('Export')
            ->icon(Heroicon::OutlinedArrowDownTray)
            ->deselectRecordsAfterCompletion()
            ->action(function (Collection $records): BinaryFileResponse {
                /** @var Collection<int, Territory> $records */
                $records->loadMissing('activities.tasks');

                $tempDirectory = storage_path('app/tmp');
                File::ensureDirectoryExists($tempDirectory);

                $zipPath = $tempDirectory.DIRECTORY_SEPARATOR.'territories-'.uniqid('', true).'.zip';
                $zip = new ZipArchive;

                if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                    throw new RuntimeException("Unable to create zip archive at [{$zipPath}].");
                }

                foreach ($records as $territory) {
                    $zip->addFromString(
                        TerritoryMtsExporter::filename($territory),
                        TerritoryMtsExporter::toMts($territory),
                    );
                }

                $zip->close();

                return response()
                    ->download($zipPath, 'territories.zip', [
                        'Content-Type' => 'application/zip',
                    ])
                    ->deleteFileAfterSend(true);
            });
    }
}
