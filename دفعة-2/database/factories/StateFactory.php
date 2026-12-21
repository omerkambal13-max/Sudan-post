<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->regexify('[A-Z]{3}[0-9]{2}'),
            'name_ar' => fake()->unique()->city(),
            'name_en' => fake()->unique()->city(),
            'is_demo' => true,
            'is_active' => true,
        ];
    }
}
