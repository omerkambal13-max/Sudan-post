<?php

namespace Database\Factories;

use App\Models\City;
use App\Models\State;
use Illuminate\Database\Eloquent\Factories\Factory;

class BranchFactory extends Factory
{
    public function definition(): array
    {
        $state = State::factory();

        return [
            'state_id' => $state,
            'city_id' => City::factory()->for($state),
            'code' => fake()->unique()->regexify('BR-[A-Z]{3}-[0-9]{3}'),
            'name_ar' => 'فرع تجريبي',
            'name_en' => 'Demo Branch',
            'branch_type' => 'branch',
            'is_demo' => true,
            'is_active' => true,
        ];
    }
}
