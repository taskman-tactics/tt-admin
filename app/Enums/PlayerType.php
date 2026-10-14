<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PlayerType: string implements HasColor, HasLabel
{
    case Contestant = 'contestant';
    case Tasker = 'tasker';

    public function getLabel(): string
    {
        return match ($this) {
            self::Contestant => 'Contestant',
            self::Tasker => 'Tasker',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Contestant => 'success',
            self::Tasker => 'gray',
        };
    }
}
