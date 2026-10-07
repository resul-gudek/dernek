<?php

namespace App\Filament\Resources\CaravanGroups\Pages;

use App\Filament\Resources\CaravanGroups\CaravanGroupResource;
use App\Filament\Support\ListStudentGroups;

class ListCaravanGroups extends ListStudentGroups
{
    protected static string $resource = CaravanGroupResource::class;
}
