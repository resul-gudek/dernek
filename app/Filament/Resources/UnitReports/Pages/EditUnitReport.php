<?php

namespace App\Filament\Resources\UnitReports\Pages;

use App\Filament\Resources\UnitReports\UnitReportResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUnitReport extends EditRecord
{
    protected static string $resource = UnitReportResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
