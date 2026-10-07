<?php

namespace App\Filament\Resources\CaravanGroups\Pages;

use App\Filament\Resources\CaravanGroups\CaravanGroupResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCaravanGroup extends EditRecord
{
    protected static string $resource = CaravanGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
