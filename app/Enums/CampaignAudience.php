<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum CampaignAudience: string implements HasLabel
{
    case All = 'all';
    case Active = 'active';
    case Debtors = 'debtors';
    case Selected = 'selected';

    public function getLabel(): string
    {
        return match ($this) {
            self::All => 'Tüm üyeler (ayrılanlar hariç)',
            self::Active => 'Aktif üyeler',
            self::Debtors => 'Aidat borcu olan üyeler',
            self::Selected => 'Seçili üyeler',
        };
    }
}
