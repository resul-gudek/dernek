<?php

namespace App\Filament\Resources\DuesPeriods\Pages;

use App\Filament\Resources\DuesPeriods\DuesPeriodResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageDuesPeriods extends ManageRecords
{
    protected static string $resource = DuesPeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
