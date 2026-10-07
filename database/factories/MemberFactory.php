<?php

namespace Database\Factories;

use App\Enums\MemberStatus;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'national_id' => static::validNationalId(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '5'.fake()->numerify('#########'),
            'city' => fake()->city(),
            'joined_at' => fake()->dateTimeBetween('-5 years'),
            'status' => MemberStatus::Active,
        ];
    }

    /** Algoritmaya uygun rastgele T.C. kimlik numarası üretir. */
    public static function validNationalId(): string
    {
        $d = [random_int(1, 9)];
        for ($i = 1; $i < 9; $i++) {
            $d[] = random_int(0, 9);
        }

        $odd = $d[0] + $d[2] + $d[4] + $d[6] + $d[8];
        $even = $d[1] + $d[3] + $d[5] + $d[7];
        $d[9] = ((($odd * 7) - $even) % 10 + 10) % 10;
        $d[10] = array_sum($d) % 10;

        return implode('', $d);
    }
}
