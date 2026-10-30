<?php

namespace App\Enums;

use Filament\Support\Colors\Color;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TaskTier: string implements HasColor, HasLabel {
    case Easy = 'easy';
    case Medium = 'medium';
    case Hard = 'hard';
    case Elite = 'elite';
    case Passive = 'passive';
    case Extra = 'extra';
    case Pets = 'pets';

    public function getLabel(): string {
        return $this->name;
    }

    /**
     * @return string|array<int, string>
     */
    public function getColor(): string|array {
        return match ($this) {
            // Opal — milky cyan/sky
            self::Easy => Color::Sky,
            // Emerald
            self::Medium => Color::Emerald,
            // Dragonstone — violet/purple
            self::Hard => Color::Violet,
            // Zenyte — warm orange
            self::Elite => Color::Orange,
            self::Passive => Color::Gray,
            self::Extra => Color::Cyan,
            self::Pets => Color::Pink,
        };
    }

    public function getTroops(bool $isPassive): int {
        return match ($this) {
            self::Easy => $isPassive ? 1 : 4,
            self::Medium => $isPassive ? 2 : 6,
            self::Hard => $isPassive ? 4 : 12,
            self::Elite => $isPassive ? 5 : 16,
            self::Passive, self::Extra, self::Pets => 3,
        };
    }

    public function isCombatTier(): bool {
        return match ($this) {
            self::Easy, self::Medium, self::Hard, self::Elite => true,
            default => false,
        };
    }
}
