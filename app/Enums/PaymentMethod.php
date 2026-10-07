<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentMethod: string implements HasLabel
{
    case PayTR = 'paytr';
    case Cash = 'cash';
    case BankTransfer = 'bank_transfer';

    public function getLabel(): string
    {
        return match ($this) {
            self::PayTR => 'Kredi Kartı (PayTR)',
            self::Cash => 'Nakit',
            self::BankTransfer => 'Havale / EFT',
        };
    }
}
