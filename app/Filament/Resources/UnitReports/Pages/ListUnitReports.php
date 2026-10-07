<?php

namespace App\Filament\Resources\UnitReports\Pages;

use App\Filament\Resources\UnitReports\UnitReportResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUnitReports extends ListRecords
{
    protected static string $resource = UnitReportResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
