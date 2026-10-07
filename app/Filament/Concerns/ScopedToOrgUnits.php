<?php

namespace App\Filament\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Komisyon/birim sorumlularının yalnızca yönettikleri birimlerin kayıtlarını görmesini sağlar.
 * Yönetici ve Süper Admin hepsini görür. Birime bağlı olmayan kayıtlar yalnızca onlara görünür.
 */
trait ScopedToOrgUnits
{
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if (! $user instanceof User) {
            return $query->whereRaw('1 = 0');
        }

        return $user->isOrgWide() ? $query : static::scopeToOrgUnits($query, $user->managedOrgUnitIds());
    }

    /** @param  list<int>  $unitIds */
    protected static function scopeToOrgUnits(Builder $query, array $unitIds): Builder
    {
        return $query->whereIn('org_unit_id', $unitIds);
    }
}
