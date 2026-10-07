<?php

namespace App\Filament\Resources\KasifGroups\Pages;

use App\Filament\Resources\KasifGroups\KasifGroupResource;
use App\Filament\Support\ListStudentGroups;

class ListKasifGroups extends ListStudentGroups
{
    protected static string $resource = KasifGroupResource::class;
}
