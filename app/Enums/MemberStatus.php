<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum MemberStatus: string implements HasColor, HasLabel
{
    case Candidate = 'candidate';
    case Active = 'active';
    case Passive = 'passive';
    case Left = 'left';

    public function getLabel(): string
    {
        return match ($this) {
            self::Candidate => 'Aday (Başvuru)',
            self::Active => 'Aktif',
            self::Passive => 'Pasif',
            self::Left => 'Ayrıldı',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Candidate => 'warning',
            self::Active => 'success',
            self::Passive => 'gray',
            self::Left => 'danger',
        };
    }
}
