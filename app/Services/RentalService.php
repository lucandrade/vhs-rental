<?php

namespace App\Services;

use App\Models\Movie;
use App\Models\Rental;
use App\Repositories\RentalRepository;
use App\Repositories\MovieRepository;
use App\ValueObjects\RentalSearch;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class RentalService
{
    public function __construct(
        private readonly RentalRepository $rentalRepository,
        private readonly MovieRepository $movieRepository,
    ) {}
    
    public function search(RentalSearch $search): Paginator
    {
        return $this->rentalRepository->search($search);
    }

    public function processRental(array $data): Rental
    {
        return DB::transaction(function () use ($data) {
            $rentedAt = Carbon::parse($data['rented_at']);
            $dueDate = Carbon::parse($data['due_date']);
            
            $days = max(1, $rentedAt->diffInDays($dueDate)); 

            $totalPrice = 0;
            $rentalItemsData = [];

            foreach ($data['items'] as $item) {
                $movie = Movie::lockForUpdate()->findOrFail($item['movie_id']);
                
                if ($movie->stock < $item['quantity']) {
                    throw new Exception("Not enough stock for {$movie->title}");
                }

                $totalPrice += ($movie->daily_rate * $item['quantity'] * $days);

                $rentalItemsData[] = [
                    'movie_id' => $movie->id,
                    'quantity' => $item['quantity'],
                    'daily_rate' => $movie->daily_rate,
                ];

                $movie->decrement('stock', $item['quantity']);
            }

            $rental = $this->rentalRepository->create([
                'customer_id' => $data['customer_id'],
                'rented_at' => $data['rented_at'],
                'due_date' => $data['due_date'],
                'total_price' => $totalPrice,
            ]);

            foreach ($rentalItemsData as $itemData) {
                $this->rentalRepository->createItem($rental, $itemData);
            }

            return $rental;
        });
    }

    public function returnRental(Rental $rental): void
    {
        if ($rental->returned_at) {
            throw new Exception('This rental is already returned.');
        }

        DB::transaction(function () use ($rental) {
            $this->rentalRepository->update($rental, ['returned_at' => now()]);
            
            foreach ($rental->items as $item) {
                $item->movie->increment('stock', $item->quantity);
            }
        });
    }

    public function deleteRental(Rental $rental): void
    {
        DB::transaction(function () use ($rental) {
            if (!$rental->returned_at) {
                foreach ($rental->items as $item) {
                    $item->movie->increment('stock_quantity', $item->quantity);
                }
            }
            $rental->delete();
        });
    }

    public function listDueToday(): Collection
    {
        return $this->rentalRepository->listDueToday();
    }

    public function listDue(): Collection
    {
        return $this->rentalRepository->listDue();
    }

    public function listByMovie(int $movieId): Collection
    {
        return $this->rentalRepository->listByMovie($movieId);
    }
}
