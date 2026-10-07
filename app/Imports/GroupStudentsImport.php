<?php

namespace App\Imports;

use App\Enums\StudentGroupType;
use App\Models\GroupStudent;
use App\Models\StudentGroup;
use Illuminate\Support\Collection;

/**
 * Sütunlar (ilk satır başlık): Grup, Ad Soyad, Telefon, Sınıf, Okul, Veli Ad Soyad, Veli Telefon.
 * Belirli bir gruba yükleniyorsa "Grup" sütunu yok sayılır; genel yüklemede yoksa grup otomatik açılır.
 * Aynı grupta aynı ad soyad + telefon zaten varsa satır atlanır.
 */
class GroupStudentsImport extends SpreadsheetImport
{
    public function __construct(private StudentGroupType $type, private ?StudentGroup $group = null) {}

    protected function importRow(Collection $row, int $line): ?string
    {
        $name = $this->text($row, 'ad_soyad', 'adsoyad', 'ad');

        if (! $name) {
            return 'ad soyad boş';
        }

        $group = $this->group;

        if (! $group) {
            $groupName = $this->text($row, 'grup', 'grup_adi');

            if (! $groupName) {
                return "grup adı boş ({$name})";
            }

            $group = StudentGroup::firstOrCreate(['type' => $this->type, 'name' => $groupName]);
        }

        $phone = $this->text($row, 'telefon');

        if ($group->students()->where('name', $name)->where('phone', $phone)->exists()) {
            return "zaten kayıtlı ({$name})";
        }

        GroupStudent::create([
            'student_group_id' => $group->id,
            'name' => $name,
            'phone' => $phone,
            'grade' => $this->text($row, 'sinif'),
            'school' => $this->text($row, 'okul', 'lise', 'ortaokul'),
            'parent_name' => $this->text($row, 'veli_ad_soyad', 'veli_adi_soyadi', 'veli'),
            'parent_phone' => $this->text($row, 'veli_telefon', 'veli_telefonu'),
        ]);

        return null;
    }
}
