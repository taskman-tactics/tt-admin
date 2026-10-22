<?php

namespace App\Filament\Resources\Territories\Actions;

use App\Filament\Resources\Territories\Export\TerritoryMtsExporter;
use App\Models\Territory;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportTerritoryAction {
    public static function make(string $name = 'export'): Action {
        return Action::make($name)
            ->label('Export')
            ->icon(Heroicon::OutlinedArrowDownTray)
            ->action(function (Territory $record): StreamedResponse {
                $filename = TerritoryMtsExporter::filename($record);
                $contents = TerritoryMtsExporter::toMts($record);

                return response()->streamDownload(
                    function () use ($contents): void {
                        echo $contents;
                    },
                    $filename,
                    ['Content-Type' => 'text/typescript; charset=UTF-8'],
                );
            });
    }
}
