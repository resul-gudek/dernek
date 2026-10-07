<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * T.C. Kimlik No algoritma kontrolü (11 hane, ilk hane 0 değil, 10. ve 11. hane kontrol basamakları).
 */
class TurkishNationalId implements ValidationRule
{
    public static function isValid(?string $value): bool
    {
        if (! is_string($value) || ! preg_match('/^[1-9]\d{10}$/', $value)) {
            return false;
        }

        $d = array_map('intval', str_split($value));
        $odd = $d[0] + $d[2] + $d[4] + $d[6] + $d[8];
        $even = $d[1] + $d[3] + $d[5] + $d[7];

        $tenth = (($odd * 7) - $even) % 10;
        if ($tenth < 0) {
            $tenth += 10;
        }

        return $d[9] === $tenth
            && $d[10] === array_sum(array_slice($d, 0, 10)) % 10;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! static::isValid($value)) {
            $fail('Geçerli bir T.C. kimlik numarası giriniz.');
        }
    }
}
