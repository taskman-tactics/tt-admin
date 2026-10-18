<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;

enum DinkStatus: string implements HasColor {
    case Received = 'received';
    case Forwarded = 'forwarded';
    case Dropped = 'dropped';
    case Error = 'error';

    public function getColor(): string {
        return match ($this) {
            self::Received => 'warning',
            self::Forwarded => 'success',
            self::Dropped => 'info',
            self::Error => 'danger',
        };
    }
}
