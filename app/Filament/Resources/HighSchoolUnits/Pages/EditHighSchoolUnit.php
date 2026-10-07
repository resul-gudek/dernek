<?php

namespace App\Filament\Resources\HighSchoolUnits\Pages;

use App\Filament\Resources\HighSchoolUnits\HighSchoolUnitResource;
use Filament\Resources\Pages\EditRecord;

class EditHighSchoolUnit extends EditRecord
{
    protected static string $resource = HighSchoolUnitResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
