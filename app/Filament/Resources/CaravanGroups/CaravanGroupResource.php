<?php

namespace App\Filament\Resources\CaravanGroups;

use App\Enums\StudentGroupType;
use App\Filament\Support\StudentGroupResource;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class CaravanGroupResource extends StudentGroupResource
{
    protected static ?string $slug = 'karavan-gruplari';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationParentItem = 'Lise Komisyonu';

    protected static ?int $navigationSort = 2;

    public static function groupType(): StudentGroupType
    {
        return StudentGroupType::Caravan;
    }

    protected static function pageClass(string $page): string
    {
        return match ($page) {
            'list' => Pages\ListCaravanGroups::class,
            'create' => Pages\CreateCaravanGroup::class,
            'edit' => Pages\EditCaravanGroup::class,
        };
    }
}
