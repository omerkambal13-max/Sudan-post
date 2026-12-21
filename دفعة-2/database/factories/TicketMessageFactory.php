<?php

namespace Database\Factories;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketMessageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'support_ticket_id' => SupportTicket::factory(),
            'sender_id' => User::factory(),
            'message' => 'رسالة تجريبية',
        ];
    }
}
