<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeliveryTaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'shipment_id' => Shipment::factory(),
            'branch_id' => Branch::factory(),
            'assigned_to' => User::factory(),
            'assigned_by' => User::factory(),
            'status' => 'assigned',
            'cod_amount' => 0,
        ];
    }
}
