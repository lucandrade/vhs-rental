<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Rental;
use App\Models\Customer;
use App\Models\RentalItem;
use Illuminate\Database\Seeder;

class RentalSeeder extends Seeder
{
    public function run(): void
    {
        $movies = Movie::all();
        
        if ($movies->isEmpty()) {
            $this->command->error("No movies found! Run your MovieSeeder first.");
            return;
        }

        if (Rental::query()->count() >= 15) {
            $this->command->info("Rental already seeded");
            return;
        }

        $p = 0;

        Customer::get()->each(function ($customer) use ($movies, &$p) {
            $types = ['active', 'returned', 'dueToday', 'overdue'];
            $currentType = $types[$p % count($types)];

            $rental = Rental::factory()->$currentType()->create([
                'customer_id' => $customer->id
            ]);

            $selectedMovies = Movie::query()->where('stock', '>', 0)->inRandomOrder()->take(rand(1, 3))->get();
            
            foreach ($selectedMovies as $movie) {
                $movie->decrement('stock', 1);
                RentalItem::factory()->create([
                    'rental_id' => $rental->id,
                    'movie_id' => $movie->id,
                    'daily_rate' => $movie->daily_rate
                ]);
            }

            // Update total price based on the daily rates of the items
            $total = $rental->items->sum('daily_rate') * 3; // assuming 3-day flat rental
            $rental->update(['total_price' => $total]);
            $p++;

            return;

            foreach ($types as $type) {
                // Create the rental record using the specific state
                $rental = Rental::factory()->$type()->create([
                    'customer_id' => $customer->id
                ]);

                $selectedMovies = $movies->random(rand(1, 3));
                
                foreach ($selectedMovies as $movie) {
                    RentalItem::factory()->create([
                        'rental_id' => $rental->id,
                        'movie_id' => $movie->id,
                    ]);
                }

                // Update total price based on the daily rates of the items
                $total = $rental->items->sum('daily_rate') * 3; // assuming 3-day flat rental
                $rental->update(['total_price' => $total]);
            }
        });
    }
}
