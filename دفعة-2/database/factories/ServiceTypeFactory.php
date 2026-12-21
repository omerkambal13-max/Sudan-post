<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->regexify('SVC-[A-Z]{3}-[0-9]{3}'),
            'name_ar' => 'خدمة تجريبية',
            'name_en' => 'Demo Service',
            'shipping_scope' => 'domestic',
            'min_weight_kg' => 0,
            'max_weight_kg' => 30,
            'estimated_days' => 5,
            'is_active' => true,
        ];
    }
}
