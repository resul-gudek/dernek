<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum DebtUnit: string implements HasLabel
{
    case Try = 'try';
    case Gram = 'gr';

    public function getLabel(): string
    {
        return match ($this) {
            self::Try => 'TL',
            self::Gram => 'Gram (gr)',
        };
    }

    public function symbol(): string
    {
        return match ($this) {
            self::Try => '₺',
            self::Gram => 'gr',
        };
    }

    public function format(float|int|string|null $amount): string
    {
        $number = number_format((float) $amount, $this === self::Try ? 2 : 3, ',', '.');

        return $this === self::Try ? "{$number} ₺" : rtrim(rtrim($number, '0'), ',').' gr';
    }
}
