<?php

namespace App\Filament\Resources\KasifGroups;

use App\Enums\StudentGroupType;
use App\Filament\Support\StudentGroupResource;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class KasifGroupResource extends StudentGroupResource
{
    protected static ?string $slug = 'kasif-gruplari';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationParentItem = 'Ortaokul Komisyonu';

    protected static ?int $navigationSort = 2;

    public static function groupType(): StudentGroupType
    {
        return StudentGroupType::Kasif;
    }

    protected static function pageClass(string $page): string
    {
        return match ($page) {
            'list' => Pages\ListKasifGroups::class,
            'create' => Pages\CreateKasifGroup::class,
            'edit' => Pages\EditKasifGroup::class,
        };
    }
}
