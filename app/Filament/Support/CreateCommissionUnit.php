<?php

namespace App\Filament\Support;

use Filament\Resources\Pages\CreateRecord;

abstract class CreateCommissionUnit extends CreateRecord
{
    /** Yeni birim, menüdeki komisyonun altına bağlanır. */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['parent_id'] = static::getResource()::commission()?->id;

        return $data;
    }
}
