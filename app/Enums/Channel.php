<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum Channel: string implements HasIcon, HasLabel
{
    case Sms = 'sms';
    case Email = 'email';

    public function getLabel(): string
    {
        return match ($this) {
            self::Sms => 'SMS',
            self::Email => 'E-posta',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Sms => 'heroicon-o-device-phone-mobile',
            self::Email => 'heroicon-o-envelope',
        };
    }
}
