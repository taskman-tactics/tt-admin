<?php

namespace App\Filament\Resources\Territories\Pages;

use App\Filament\Resources\Regions\RegionResource;
use App\Filament\Resources\Territories\TerritoryResource;
use App\Filament\Support\AncestorBreadcrumbs;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTerritory extends EditRecord {
    protected static string $resource = TerritoryResource::class;

    /**
     * @return array<string>
     */
    public function getBreadcrumbs(): array {
        return [
            ...AncestorBreadcrumbs::make($this->getRecord(), [
                ['region', RegionResource::class],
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
