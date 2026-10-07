<?php

namespace App\Filament\Resources\MiddleSchoolCommission;

use App\Enums\Commission;
use App\Filament\Support\CommissionMemberResource;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class MiddleSchoolCommissionResource extends CommissionMemberResource
{
    protected static ?string $slug = 'ortaokul-komisyonu';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?int $navigationSort = 2;

    public static function commission(): Commission
    {
        return Commission::MiddleSchool;
    }

    protected static function pageClass(): string
    {
        return Pages\ManageMiddleSchoolCommissionMembers::class;
    }
}
