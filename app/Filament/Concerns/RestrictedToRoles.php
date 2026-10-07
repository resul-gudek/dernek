<?php

namespace App\Filament\Concerns;

use App\Enums\Role;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/**
 * Filament kaynağını yalnızca belirli rollere açar. Süper Admin her zaman erişir.
 * Kullanan sınıf `allowedRoles()` tanımlamalıdır.
 */
trait RestrictedToRoles
{
    /** @return list<Role> */
    abstract protected static function allowedRoles(): array;

    public static function userHasAllowedRole(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        return $user->hasAnyRole([
            Role::SuperAdmin->value,
            ...array_map(fn (Role $role) => $role->value, static::allowedRoles()),
        ]);
    }

    public static function getAuthorizationResponse(string|UnitEnum $action, ?Model $record = null): Response
    {
        if (! static::userHasAllowedRole()) {
            return Response::deny();
        }

        return parent::getAuthorizationResponse($action, $record);
    }
}
