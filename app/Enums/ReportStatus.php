<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ReportStatus: string implements HasColor, HasLabel
{
    case Draft = 'draft';
    case Submitted = 'submitted';

    public function getLabel(): string
    {
        return match ($this) {
            self::Draft => 'Taslak',
            self::Submitted => 'Teslim edildi',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Draft => 'warning',
            self::Submitted => 'success',
        };
    }
}
