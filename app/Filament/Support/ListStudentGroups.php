<?php

namespace App\Filament\Support;

use App\Exports\GroupStudentsExport;
use App\Imports\GroupStudentsImport;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

/** Karavan/Kâşif grup listeleri: tüm grupların öğrencilerini tek Excel'de indirip yükleme. */
abstract class ListStudentGroups extends ListRecords
{
    protected function getHeaderActions(): array
    {
        $type = static::getResource()::groupType();

        return [
            ExcelActions::export(fn () => new GroupStudentsExport($type), str($type->pluralLabel())->slug()->toString()),
            ExcelActions::import(
                fn () => new GroupStudentsImport($type),
                'Grup, Ad Soyad, Telefon, Sınıf, Okul, Veli Ad Soyad, Veli Telefon (grup yoksa otomatik oluşturulur)',
                'öğrenci',
            ),
            CreateAction::make(),
        ];
    }
}
