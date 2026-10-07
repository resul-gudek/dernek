<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum OrgLevel: string implements HasColor, HasLabel
{
    case Root = 'root';
    case Commission = 'commission';
    case Unit = 'unit';

    public function getLabel(): string
    {
        return match ($this) {
            self::Root => 'Başkanlık',
            self::Commission => 'Komisyon',
            self::Unit => 'Birim',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Root => 'danger',
            self::Commission => 'primary',
            self::Unit => 'gray',
        };
    }
}
