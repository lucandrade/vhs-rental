<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'    => "{$this->faker->firstName()} {$this->faker->lastName()}",
            'email'   => $this->faker->unique()->safeEmail(),
            'address' => $this->faker->address(),
            'phone'   => $this->faker->phoneNumber(),
            // created_at and updated_at are handled automatically by Laravel
        ];
    }
}
