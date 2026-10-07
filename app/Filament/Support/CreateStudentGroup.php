<?php

namespace App\Filament\Support;

use Filament\Resources\Pages\CreateRecord;

abstract class CreateStudentGroup extends CreateRecord
{
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = static::getResource()::groupType();

        return $data;
    }
}
