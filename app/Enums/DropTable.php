<?php

namespace App\Enums;

use Filament\Support\Colors\Color;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum DropTable: string implements HasColor, HasLabel {
    case Main = 'main';
    case Pre = 'pre';
    case Tertiary = 'tertiary';

    public function getLabel(): string {
        return match ($this) {
            self::Main => 'Main',
            self::Pre => 'Pre',
            self::Tertiary => 'Tertiary',
        };
    }

    public function getColor(): string|array {
        return match ($this) {
            self::Main => 'primary',
            self::Pre => Color::Amber,
            self::Tertiary => Color::Violet,
        };
    }
}
