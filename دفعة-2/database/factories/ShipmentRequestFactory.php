<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\ServiceType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ShipmentRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'public_id' => (string) Str::ulid(),
            'customer_id' => User::factory(),
            'service_type_id' => ServiceType::factory(),
            'origin_branch_id' => Branch::factory(),
            'destination_branch_id' => Branch::factory(),
            'sender_name' => 'مرسل تجريبي',
            'sender_phone' => '249900000001',
            'sender_address' => 'عنوان المصدر',
            'receiver_name' => 'مستلم تجريبي',
            'receiver_phone' => '249900000002',
            'receiver_address' => 'عنوان الوجهة',
            'contents_description' => 'محتوى تجريبي',
            'declared_weight' => 1.5,
            'pieces_count' => 1,
            'currency_code' => 'SDG',
            'status' => 'pending_review',
            'submitted_at' => now(),
        ];
    }
}
