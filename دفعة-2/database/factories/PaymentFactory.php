<?php

namespace Database\Factories;

use App\Models\Shipment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'shipment_id' => Shipment::factory(),
            'receipt_number' => 'RC-' . fake()->unique()->numerify('######'),
            'amount' => 1000,
            'currency_code' => 'SDG',
            'method' => 'cash',
            'status' => 'collected',
            'collected_at' => now(),
            'collected_by' => User::factory(),
        ];
    }
}
