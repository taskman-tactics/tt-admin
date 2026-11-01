<?php

namespace App\Filament\Resources\Reinforcements\Pages;

use App\Filament\Resources\Reinforcements\ReinforcementResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewReinforcement extends ViewRecord {
    protected static string $resource = ReinforcementResource::class;

    protected function getHeaderActions(): array {
        return [
            EditAction::make(),
        ];
    }
}
