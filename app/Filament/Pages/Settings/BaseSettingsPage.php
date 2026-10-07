<?php

namespace App\Filament\Pages\Settings;

use App\Enums\Role;
use Filament\Pages\SettingsPage;
use UnitEnum;

abstract class BaseSettingsPage extends SettingsPage
{
    protected static string|UnitEnum|null $navigationGroup = 'Ayarlar';

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasAnyRole([Role::SuperAdmin->value, Role::Manager->value]);
    }
}
