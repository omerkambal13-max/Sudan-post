<?php

namespace Database\Factories;

use App\Models\State;
use Illuminate\Database\Eloquent\Factories\Factory;

class CityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'state_id' => State::factory(),
            'code' => fake()->unique()->regexify('[A-Z]{3}[0-9]{3}'),
            'name_ar' => fake()->city(),
            'name_en' => fake()->city(),
            'is_demo' => true,
            'is_active' => true,
        ];
    }
}
