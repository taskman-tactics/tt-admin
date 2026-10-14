<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum DropTable: string implements HasLabel
{
    case Main = 'main';
    case Pre = 'pre';
    case Tertiary = 'tertiary';

    public function getLabel(): string
    {
        return match ($this) {
            self::Main => 'Main',
            self::Pre => 'Pre',
            self::Tertiary => 'Tertiary',
        };
    }
}
