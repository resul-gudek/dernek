<?php

namespace App\Filament\Resources\HighSchoolUnits\Pages;

use App\Filament\Resources\HighSchoolUnits\HighSchoolUnitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHighSchoolUnits extends ListRecords
{
    protected static string $resource = HighSchoolUnitResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
