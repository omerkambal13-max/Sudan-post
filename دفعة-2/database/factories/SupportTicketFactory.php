<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SupportTicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'ticket_number' => 'TK-' . fake()->unique()->numerify('######'),
            'user_id' => User::factory(),
            'subject' => 'استفسار تجريبي',
            'category' => 'general',
            'priority' => 'normal',
            'status' => 'open',
        ];
    }
}
