<?php

namespace App\Filament\Resources\BankScreenshots\Pages;

use App\Filament\Resources\BankScreenshots\BankScreenshotResource;
use Filament\Resources\Pages\ListRecords;

class ListBankScreenshots extends ListRecords {
    protected static string $resource = BankScreenshotResource::class;
}
