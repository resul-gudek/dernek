<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AttendanceStatus: string implements HasColor, HasLabel
{
    case Invited = 'invited';
    case Attended = 'attended';
    case Absent = 'absent';
    case Excused = 'excused';

    public function getLabel(): string
    {
        return match ($this) {
            self::Invited => 'Davetli',
            self::Attended => 'Katıldı',
            self::Absent => 'Katılmadı',
            self::Excused => 'Mazeretli',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Invited => 'gray',
            self::Attended => 'success',
            self::Absent => 'danger',
            self::Excused => 'warning',
        };
    }
}
