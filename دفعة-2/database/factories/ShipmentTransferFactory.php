<?php

namespace Database\Factories;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShipmentTransferFactory extends Factory
{
    public function definition(): array
    {
        return [
            'transfer_number' => 'TR-' . fake()->unique()->numerify('######'),
            'origin_branch_id' => Branch::factory(),
            'destination_branch_id' => Branch::factory(),
            'status' => 'draft',
            'transport_mode' => 'demo_transport',
        ];
    }
}
