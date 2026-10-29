<?php

namespace App\Filament\Resources\Activities\Pages;

use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Regions\RegionResource;
use App\Filament\Resources\Territories\TerritoryResource;
use App\Filament\Support\AncestorBreadcrumbs;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditActivity extends EditRecord {
    protected static string $resource = ActivityResource::class;

    /**
     * @return array<string>
     */
    public function getBreadcrumbs(): array {
        return [
            ...AncestorBreadcrumbs::make($this->getRecord(), [
                ['territory.region', RegionResource::class],
                ['territory', TerritoryResource::class],
            ]),
            ...parent::getBreadcrumbs(),
        ];
    }

    protected function getHeaderActions(): array {
        return [
            DeleteAction::make(),
        ];
    }
}
