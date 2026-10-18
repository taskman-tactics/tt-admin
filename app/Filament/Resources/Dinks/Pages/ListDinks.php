<?php

namespace App\Filament\Resources\Dinks\Pages;

use App\Filament\Resources\Dinks\DinkResource;
use Filament\Resources\Pages\ListRecords;

class ListDinks extends ListRecords {
    protected static string $resource = DinkResource::class;
}
