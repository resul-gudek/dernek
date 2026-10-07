<?php

namespace App\Filament\Resources\HighSchoolUnits;

use App\Filament\Support\CommissionUnitResource;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class HighSchoolUnitResource extends CommissionUnitResource
{
    protected static ?string $slug = 'lise-komisyonu-birimleri';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationParentItem = 'Lise Komisyonu';

    protected static ?int $navigationSort = 1;

    public static function commissionKey(): string
    {
        return 'lise';
    }

    protected static function pageClass(string $page): string
    {
        return match ($page) {
            'list' => Pages\ListHighSchoolUnits::class,
            'create' => Pages\CreateHighSchoolUnit::class,
            'edit' => Pages\EditHighSchoolUnit::class,
        };
    }
}
