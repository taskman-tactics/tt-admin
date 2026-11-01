<?php

namespace App\Filament\Resources\Reinforcements\Pages;

use App\Filament\Resources\Reinforcements\ReinforcementResource;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditReinforcement extends EditRecord {
    protected static string $resource = ReinforcementResource::class;

    protected function getHeaderActions(): array {
        return [
            ViewAction::make(),
        ];
    }
}
