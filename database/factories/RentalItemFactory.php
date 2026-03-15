<?php

namespace Database\Factories;

use App\Models\RentalItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class RentalItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            // movie_id will be injected by the Seeder
            'quantity' => 1,
            'daily_rate' => $this->faker->randomFloat(2, 1.5, 4.5),
        ];
    }
}
