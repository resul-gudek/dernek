<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/** Bir kişinin komisyon/birim içindeki görevi. */
enum BoardPosition: string implements HasLabel
{
    case Head = 'head';
    case Deputy = 'deputy';
    case Secretary = 'secretary';
    case Member = 'member';

    public function getLabel(): string
    {
        return match ($this) {
            self::Head => 'Başkan / Sorumlu',
            self::Deputy => 'Yardımcı',
            self::Secretary => 'Sekreter',
            self::Member => 'Üye',
        };
    }

    /** Birimin toplantı ve raporlarını panelden yönetebilen görevler. */
    public function managesUnit(): bool
    {
        return $this !== self::Member;
    }

    /** @return list<string> */
    public static function managingValues(): array
    {
        return array_map(fn (self $p) => $p->value, array_filter(self::cases(), fn (self $p) => $p->managesUnit()));
    }
}
