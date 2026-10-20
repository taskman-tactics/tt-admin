<?php

namespace App\Enums;

use Filament\Support\Colors\Color;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PlayerRank: string implements HasColor, HasLabel {
    case Captain = 'captain';
    case Lieutenant = 'lieutenant';
    case Soldier = 'soldier';

    public function getLabel(): string {
        return match ($this) {
            self::Captain => 'Captain',
            self::Lieutenant => 'Lieutenant',
            self::Soldier => 'Soldier',
        };
    }

    public function getColor(): array {
        return match ($this) {
            self::Captain => Color::Amber,
            self::Lieutenant => Color::Zinc,
            self::Soldier => Color::Indigo,
        };
    }
}
