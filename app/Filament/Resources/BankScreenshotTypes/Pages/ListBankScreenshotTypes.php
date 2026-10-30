<?php

namespace App\Filament\Resources\BankScreenshotTypes\Pages;

use App\Filament\Resources\BankScreenshotTypes\BankScreenshotTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBankScreenshotTypes extends ListRecords {
    protected static string $resource = BankScreenshotTypeResource::class;

    protected function getHeaderActions(): array {
        return [
            CreateAction::make(),
        ];
    }
}
