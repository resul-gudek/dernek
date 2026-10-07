<?php

namespace App\Filament\Resources\MiddleSchoolUnits\Pages;

use App\Filament\Resources\MiddleSchoolUnits\MiddleSchoolUnitResource;
use Filament\Resources\Pages\EditRecord;

class EditMiddleSchoolUnit extends EditRecord
{
    protected static string $resource = MiddleSchoolUnitResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
