<?php

namespace Database\Factories;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

class SortingCenterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'branch_id' => Branch::factory(),
            'center_code' => fake()->unique()->regexify('SC-[A-Z]{3}-[0-9]{3}'),
            'capabilities' => ['manual_scan' => true],
            'is_active' => true,
        ];
    }
}
