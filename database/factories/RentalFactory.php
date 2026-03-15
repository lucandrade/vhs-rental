<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class RentalFactory extends Factory
{
    public function definition(): array
    {
        $rentedAt = $this->faker->dateTimeBetween('-2 weeks', 'now');

        return [
            'rented_at' => $rentedAt,
            'due_date' => Carbon::parse($rentedAt)->addDays(3),
            'returned_at' => null,
            'total_price' => 0,
        ];
    }

    public function active(): static
    {
        return $this->state(function (array $attributes) {
            $rentedAt = $this->faker->dateTimeBetween('-2 weeks', '-1 days');

            return [
                'rented_at' => $rentedAt,
                'returned_at' => null,
                'due_date' => Carbon::now()->addDays(3),
            ];
        });
    }

    public function returned(): static
    {
        return $this->state(function (array $attributes) {
            $rentedAt = $this->faker->dateTimeBetween('-1 weeks', '-4 days');

            return [
                'rented_at' => $rentedAt,
                'returned_at' => Carbon::parse($rentedAt)->addDays(3),
                'due_date' => Carbon::now()->addDays(3),
            ];
        });
    }

    public function dueToday(): static
    {
        return $this->state(fn (array $attributes) => [
            'rented_at' => Carbon::today()->subDays(3),
            'due_date' => Carbon::today(),
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'rented_at' => Carbon::today()->subWeeks(2),
            'due_date' => Carbon::today()->subWeeks(1),
        ]);
    }
}
