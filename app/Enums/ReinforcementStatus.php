<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ReinforcementStatus: string implements HasColor, HasLabel {
    case Dispatched = 'dispatched';
    case Reinforced = 'reinforced';
    case Returned = 'returned';

    public function getLabel(): string {
        return $this->name;
    }

    public function getColor(): string {
        return match ($this) {
            self::Dispatched => 'warning',
            self::Reinforced => 'success',
            self::Returned => 'gray',
        };
    }
}
