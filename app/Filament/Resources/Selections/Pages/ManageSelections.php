<?php

namespace App\Filament\Resources\Selections\Pages;

use App\Filament\Resources\Selections\SelectionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageSelections extends ManageRecords
{
    protected static string $resource = SelectionResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
