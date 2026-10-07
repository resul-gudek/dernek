<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Commission: string implements HasLabel
{
    case HighSchool = 'lise';
    case MiddleSchool = 'ortaokul';
    case University = 'universite';

    public function getLabel(): string
    {
        return match ($this) {
            self::HighSchool => 'Lise Komisyonu',
            self::MiddleSchool => 'Ortaokul Komisyonu',
            self::University => 'Üniversite Komisyonu',
        };
    }

    /** Okul alanının etiketi. */
    public function schoolLabel(): string
    {
        return match ($this) {
            self::HighSchool => 'Lise',
            self::MiddleSchool => 'Ortaokul',
            self::University => 'Üniversite',
        };
    }
}
