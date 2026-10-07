<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Başlık satırlı Excel/CSV içe aktarmalarının ortak tabanı.
 * Alt sınıf her satırı `importRow()` ile işler; eklenen sayısı ve atlanan satırlar toplanır.
 */
abstract class SpreadsheetImport implements ToCollection, WithHeadingRow
{
    public int $created = 0;

    /** @var list<string> */
    public array $skipped = [];

    /**
     * @param  Collection<int, Collection>  $rows
     */
    public function collection(Collection $rows): void
    {
        foreach ($rows as $i => $row) {
            // Başlık 1. satırda olduğu için veri 2. satırdan başlar.
            $line = $i + 2;

            if ($row->filter(fn ($value) => filled($value))->isEmpty()) {
                continue;
            }

            if ($reason = $this->importRow($row, $line)) {
                $this->skipped[] = "Satır {$line}: {$reason}";
            } else {
                $this->created++;
            }
        }
    }

    /** Satırı kaydeder; atlanacaksa nedenini döndürür. */
    abstract protected function importRow(Collection $row, int $line): ?string;

    /** İlk dolu sütunun değeri; Excel'in sayı olarak okuduğu hücreler (telefon gibi) metne çevrilir. */
    protected function text(Collection $row, string ...$keys): ?string
    {
        foreach ($keys as $key) {
            $value = $row[$key] ?? null;

            if (is_float($value) || is_int($value)) {
                $value = number_format($value, 0, '', '');
            }

            $value = trim((string) $value);

            if ($value !== '') {
                return mb_substr($value, 0, 255);
            }
        }

        return null;
    }
}
