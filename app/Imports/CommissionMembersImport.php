<?php

namespace App\Imports;

use App\Enums\Commission;
use App\Models\CommissionMember;
use Illuminate\Support\Collection;

/**
 * Sütunlar (ilk satır başlık): Ad Soyad, Telefon, Okul, Sınıf.
 * Aynı komisyonda aynı ad soyad + telefon zaten varsa satır atlanır.
 */
class CommissionMembersImport extends SpreadsheetImport
{
    public function __construct(private Commission $commission) {}

    protected function importRow(Collection $row, int $line): ?string
    {
        $name = $this->text($row, 'ad_soyad', 'adsoyad', 'ad');

        if (! $name) {
            return 'ad soyad boş';
        }

        $phone = $this->text($row, 'telefon');

        $exists = CommissionMember::where('commission', $this->commission)
            ->where('name', $name)
            ->where('phone', $phone)
            ->exists();

        if ($exists) {
            return "zaten kayıtlı ({$name})";
        }

        CommissionMember::create([
            'commission' => $this->commission,
            'name' => $name,
            'phone' => $phone,
            'school' => $this->text($row, 'okul', 'lise', 'ortaokul', 'universite'),
            'grade' => $this->text($row, 'sinif', 'sinif_bolum'),
        ]);

        return null;
    }
}
