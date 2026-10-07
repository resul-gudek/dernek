<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum MeetingStatus: string implements HasColor, HasLabel
{
    case Planned = 'planned';
    case Held = 'held';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return match ($this) {
            self::Planned => 'Planlandı',
            self::Held => 'Yapıldı',
            self::Cancelled => 'İptal',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Planned => 'warning',
            self::Held => 'success',
            self::Cancelled => 'gray',
        };
    }
}
