<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum DueStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Overdue = 'overdue';
    case Paid = 'paid';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Bekliyor',
            self::Overdue => 'Gecikmiş',
            self::Paid => 'Ödendi',
            self::Cancelled => 'İptal',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Overdue => 'danger',
            self::Paid => 'success',
            self::Cancelled => 'gray',
        };
    }

    /** @return list<self> */
    public static function unpaid(): array
    {
        return [self::Pending, self::Overdue];
    }
}
