<?php

namespace App\Filament\Support;

use App\Exports\CommissionMembersExport;
use App\Imports\CommissionMembersImport;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

abstract class ManageCommissionMembers extends ManageRecords
{
    protected function getHeaderActions(): array
    {
        $commission = static::getResource()::commission();

        return [
            ExcelActions::export(fn () => new CommissionMembersExport($commission), str($commission->getLabel())->slug()->toString()),
            ExcelActions::import(fn () => new CommissionMembersImport($commission), 'Ad Soyad, Telefon, Okul, Sınıf', 'kişi'),
            CreateAction::make()->mutateDataUsing(function (array $data): array {
                $data['commission'] = static::getResource()::commission();

                return $data;
            }),
        ];
    }
}
