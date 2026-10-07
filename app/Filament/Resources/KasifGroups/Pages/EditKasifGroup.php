<?php

namespace App\Filament\Resources\KasifGroups\Pages;

use App\Filament\Resources\KasifGroups\KasifGroupResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKasifGroup extends EditRecord
{
    protected static string $resource = KasifGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
