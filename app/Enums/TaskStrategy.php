<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TaskStrategy: string implements HasColor, HasLabel {
    case Regular = 'regular';
    case MachineGun = 'machine-gun';

    public function getLabel(): string {
        return match ($this) {
            self::Regular => 'Regular',
            self::MachineGun => 'Machine Gun',
        };
    }

    public function getColor(): string {
        return match ($this) {
            self::Regular => 'gray',
            self::MachineGun => 'warning',
        };
    }
}
