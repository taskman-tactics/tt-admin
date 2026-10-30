<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum SubmissionStatus: string implements HasColor, HasLabel {
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Failed = 'failed';

    public function getLabel(): string {
        return $this->name;
    }

    public function getColor(): string {
        return match ($this) {
            self::Pending => 'warning',
            self::Approved => 'success',
            self::Rejected => 'danger',
            self::Failed => 'gray',
        };
    }

    public function getEmoji(): string {
        return match ($this) {
            self::Pending => '🟡',
            self::Approved => '✅',
            self::Rejected => '❌',
            self::Failed => '⚠️',
        };
    }
}
