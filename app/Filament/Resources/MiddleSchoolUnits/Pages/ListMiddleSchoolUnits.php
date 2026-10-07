<?php

namespace App\Filament\Resources\MiddleSchoolUnits\Pages;

use App\Filament\Resources\MiddleSchoolUnits\MiddleSchoolUnitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMiddleSchoolUnits extends ListRecords
{
    protected static string $resource = MiddleSchoolUnitResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
