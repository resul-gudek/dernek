<?php

namespace App\Filament\Resources\LiseCommission;

use App\Enums\Commission;
use App\Filament\Support\CommissionMemberResource;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class LiseCommissionResource extends CommissionMemberResource
{
    protected static ?string $slug = 'lise-komisyonu';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?int $navigationSort = 1;

    public static function commission(): Commission
    {
        return Commission::HighSchool;
    }

    protected static function pageClass(): string
    {
        return Pages\ManageLiseCommissionMembers::class;
    }
}
