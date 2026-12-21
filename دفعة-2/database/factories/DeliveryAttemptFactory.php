<?php

namespace Database\Factories;

use App\Models\DeliveryTask;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeliveryAttemptFactory extends Factory
{
    public function definition(): array
    {
        return [
            'delivery_task_id' => DeliveryTask::factory(),
            'attempt_number' => 1,
            'outcome' => 'failed',
            'failure_reason' => 'recipient_unavailable',
            'attempted_at' => now(),
            'recorded_by' => User::factory(),
        ];
    }
}
