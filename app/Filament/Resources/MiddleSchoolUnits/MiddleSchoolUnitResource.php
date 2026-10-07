<?php

namespace App\Filament\Resources\MiddleSchoolUnits;

use App\Filament\Support\CommissionUnitResource;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class MiddleSchoolUnitResource extends CommissionUnitResource
{
    protected static ?string $slug = 'ortaokul-komisyonu-birimleri';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationParentItem = 'Ortaokul Komisyonu';

    protected static ?int $navigationSort = 1;

    public static function commissionKey(): string
    {
        return 'ortaokul';
    }

    protected static function pageClass(string $page): string
    {
        return match ($page) {
            'list' => Pages\ListMiddleSchoolUnits::class,
            'create' => Pages\CreateMiddleSchoolUnit::class,
            'edit' => Pages\EditMiddleSchoolUnit::class,
        };
    }
}
