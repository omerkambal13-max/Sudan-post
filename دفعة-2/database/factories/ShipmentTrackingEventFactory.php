<?php

namespace Database\Factories;

use App\Models\Shipment;
use App\Models\ShipmentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShipmentTrackingEventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'shipment_id' => Shipment::factory(),
            'status_id' => ShipmentStatus::factory(),
            'occurred_at' => now(),
        ];
    }
}
