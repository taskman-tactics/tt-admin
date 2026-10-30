<?php

namespace App\Filament\Resources\BankScreenshotTypes\Pages;

use App\Filament\Resources\BankScreenshotTypes\BankScreenshotTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBankScreenshotType extends EditRecord {
    protected static string $resource = BankScreenshotTypeResource::class;

    protected function getHeaderActions(): array {
        return [
            DeleteAction::make()
                ->visible(fn (): bool => BankScreenshotTypeResource::canDelete($this->getRecord())),
        ];
    }
}
