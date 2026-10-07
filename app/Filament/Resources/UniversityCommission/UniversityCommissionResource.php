<?php

namespace App\Filament\Resources\UniversityCommission;

use App\Enums\Commission;
use App\Filament\Support\CommissionMemberResource;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class UniversityCommissionResource extends CommissionMemberResource
{
    protected static ?string $slug = 'universite-komisyonu';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static ?int $navigationSort = 3;

    public static function commission(): Commission
    {
        return Commission::University;
    }

    protected static function pageClass(): string
    {
        return Pages\ManageUniversityCommissionMembers::class;
    }
}
