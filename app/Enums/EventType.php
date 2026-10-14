<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum EventType: string implements HasColor, HasIcon, HasLabel
{
    case Attack = 'attack';
    case Capture = 'capture';
    case Points = 'points';

    public function getLabel(): string
    {
        return match ($this) {
            self::Attack => 'Attack',
            self::Capture => 'Capture',
            self::Points => 'Points',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Attack => 'warning',
            self::Capture => 'success',
            self::Points => 'info',
        };
    }

    public function getIcon(): Heroicon
    {
        return match ($this) {
            self::Attack => Heroicon::Bolt,
            self::Capture => Heroicon::Flag,
            self::Points => Heroicon::Trophy,
        };
    }
}
