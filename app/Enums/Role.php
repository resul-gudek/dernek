<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Role: string implements HasLabel
{
    case SuperAdmin = 'super_admin';
    case Manager = 'yonetici';
    case Accountant = 'muhasebe';
    case Editor = 'editor';
    case UnitLead = 'birim_sorumlusu';

    public function getLabel(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Süper Admin',
            self::Manager => 'Yönetici',
            self::Accountant => 'Muhasebe',
            self::Editor => 'Editör',
            self::UnitLead => 'Komisyon / Birim Sorumlusu',
        };
    }
}
