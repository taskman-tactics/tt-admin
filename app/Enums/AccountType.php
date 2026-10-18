<?php

namespace App\Enums;

use Filament\Support\Colors\Color;
use Filament\Support\Contracts\HasColor;

enum AccountType: string implements HasColor {
    case Normal = 'NORMAL';
    case Ironman = 'IRONMAN';
    case HardcoreIronman = 'HARDCORE_IRONMAN';
    case UltimateIronman = 'ULTIMATE_IRONMAN';
    case GroupIronman = 'GROUP_IRONMAN';
    case HardcoreGroupIronman = 'HARDCORE_GROUP_IRONMAN';
    case UnrankedGroupIronman = 'UNRANKED_GROUP_IRONMAN';

    public function getColor(): string|array {
        return match ($this) {
            self::Normal => 'gray',
            self::Ironman => Color::Zinc,
            self::HardcoreIronman => 'danger',
            self::UltimateIronman => Color::Stone,
            self::GroupIronman => 'info',
            self::HardcoreGroupIronman => Color::Rose,
            self::UnrankedGroupIronman => 'success',
        };
    }
}
