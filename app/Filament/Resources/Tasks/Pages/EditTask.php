<?php

namespace App\Filament\Resources\Tasks\Pages;

use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Regions\RegionResource;
use App\Filament\Resources\Tasks\TaskResource;
use App\Filament\Resources\Territories\TerritoryResource;
use App\Filament\Support\AncestorBreadcrumbs;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTask extends EditRecord {
    protected static string $resource = TaskResource::class;

    /**
     * @return array<string>
     */
    public function getBreadcrumbs(): array {
        return [
            ...AncestorBreadcrumbs::make($this->getRecord(), [
                ['activity.territory.region', RegionResource::class],
                ['activity.territory', TerritoryResource::class],
                ['activity', ActivityResource::class],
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
