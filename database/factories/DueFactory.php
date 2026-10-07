<?php

namespace Database\Factories;

use App\Enums\DueStatus;
use App\Models\Due;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Due>
 */
class DueFactory extends Factory
{
    public function definition(): array
    {
        return [
            'member_id' => Member::factory(),
            'description' => now()->year.' Yıllık Aidat',
            'amount' => 500,
            'due_date' => now()->addMonth(),
            'status' => DueStatus::Pending,
        ];
    }
}
