<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum StudentGroupType: string implements HasLabel
{
    case Caravan = 'karavan';
    case Kasif = 'kasif';

    public function getLabel(): string
    {
        return match ($this) {
            self::Caravan => 'Karavan Grubu',
            self::Kasif => 'Kâşif Grubu',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::Caravan => 'Karavan Grupları',
            self::Kasif => 'Kâşif Grupları',
        };
    }

    /** Öğrenci okul alanının etiketi. */
    public function schoolLabel(): string
    {
        return match ($this) {
            self::Caravan => 'Lise',
            self::Kasif => 'Ortaokul',
        };
    }
}
