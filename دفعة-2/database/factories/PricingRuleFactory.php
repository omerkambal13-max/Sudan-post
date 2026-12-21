<?php

namespace Database\Factories;

use App\Models\ServiceType;
use Illuminate\Database\Eloquent\Factories\Factory;

class PricingRuleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'service_type_id' => ServiceType::factory(),
            'min_weight_kg' => 0,
            'max_weight_kg' => 5,
            'base_fee' => 1000,
            'fee_per_extra_kg' => 100,
            'currency_code' => 'SDG',
            'effective_from' => now()->toDateString(),
            'is_active' => true,
        ];
    }
}
