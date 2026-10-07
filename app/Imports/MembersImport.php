<?php

namespace App\Imports;

use App\Enums\MemberStatus;
use App\Models\Member;
use App\Rules\TurkishNationalId;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Throwable;

/**
 * Beklenen sütunlar (ilk satır başlık): ad, soyad, tc, telefon, eposta, il, ilce, uyelik_tarihi
 * Aynı T.C. veya e-posta ile kayıtlı üyeler atlanır.
 */
class MembersImport implements ToCollection, WithHeadingRow
{
    public int $created = 0;

    /** @var list<string> */
    public array $skipped = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $i => $row) {
            $line = $i + 2;
            $firstName = trim((string) ($row['ad'] ?? ''));
            $lastName = trim((string) ($row['soyad'] ?? ''));

            if ($firstName === '' || $lastName === '') {
                $this->skipped[] = "Satır {$line}: ad/soyad boş";

                continue;
            }

            $nationalId = preg_replace('/\D/', '', (string) ($row['tc'] ?? '')) ?: null;
            $email = trim((string) ($row['eposta'] ?? $row['e_posta'] ?? '')) ?: null;

            if ($nationalId && ! TurkishNationalId::isValid($nationalId)) {
                $this->skipped[] = "Satır {$line}: geçersiz T.C. ({$firstName} {$lastName})";

                continue;
            }

            if (($nationalId && Member::withTrashed()->whereNationalId($nationalId)->exists())
                || ($email && Member::withTrashed()->where('email', $email)->exists())) {
                $this->skipped[] = "Satır {$line}: zaten kayıtlı ({$firstName} {$lastName})";

                continue;
            }

            Member::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'national_id' => $nationalId,
                'phone' => trim((string) ($row['telefon'] ?? '')) ?: null,
                'email' => $email,
                'city' => $row['il'] ?? null,
                'district' => $row['ilce'] ?? null,
                'joined_at' => $this->parseDate($row['uyelik_tarihi'] ?? null) ?? today(),
                'status' => MemberStatus::Active,
            ]);

            $this->created++;
        }
    }

    private function parseDate(mixed $value): ?Carbon
    {
        if (blank($value)) {
            return null;
        }

        try {
            return is_numeric($value)
                ? Carbon::instance(ExcelDate::excelToDateTimeObject($value))
                : Carbon::createFromFormat('d.m.Y', (string) $value);
        } catch (Throwable) {
            return null;
        }
    }
}
