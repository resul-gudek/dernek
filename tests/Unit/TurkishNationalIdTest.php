<?php

namespace Tests\Unit;

use App\Rules\TurkishNationalId;
use Database\Factories\MemberFactory;
use PHPUnit\Framework\TestCase;

class TurkishNationalIdTest extends TestCase
{
    public function test_valid_numbers_pass(): void
    {
        $this->assertTrue(TurkishNationalId::isValid('10000000146'));

        for ($i = 0; $i < 50; $i++) {
            $this->assertTrue(TurkishNationalId::isValid(MemberFactory::validNationalId()));
        }
    }

    public function test_invalid_numbers_fail(): void
    {
        foreach (['10000000145', '00000000146', '1234567890', '123456789012', 'abcdefghijk', '', null] as $value) {
            $this->assertFalse(TurkishNationalId::isValid($value), (string) $value);
        }
    }
}
