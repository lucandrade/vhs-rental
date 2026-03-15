<?php

namespace Database\Seeders;

use App\Factories\MovieFactory;
use App\Models\User;
use App\Services\MovieService;
use App\Services\TmdbService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    use WithoutModelEvents;

    public function __construct(
        private readonly TmdbService $tmdbService,
        private readonly MovieFactory $movieFactory,
        private readonly MovieService $movieService,
    ) {}

    public function run(): void
    {
        $this->command->info('Fetching the Matrix...');
        $tmdbMovie = $this->tmdbService->fetchMovie(603);
        $movie = $this->movieFactory->fromTmdb(
            $tmdbMovie,
            $this->getStock($tmdbMovie['vote_average']),
            $this->getRate($tmdbMovie['vote_average'])
        );
        $this->movieService->saveMovie($movie);
        $this->populateMovies();
    }

    private function populateMovies(): void
    {
        $this->command->info('Fetching popular movies from TMDB...');
        $moviesInserted = \App\Models\Movie::query()->count();
        $maxMovies = 500;
        $page = 1;

        while ($moviesInserted < $maxMovies && $page <= 25) {
            $pageItems = $this->tmdbService->fetchPopular($page);

            foreach ($pageItems as $pageItem) {
                if (!array_key_exists('id', $pageItem)) {
                    continue;
                }

                if (!array_key_exists('original_language', $pageItem) || $pageItem['original_language'] !== 'en') {
                    continue;
                }

                $tmdbMovie = $this->tmdbService->fetchMovie($pageItem['id']);

                $this->command->info("Saving {$tmdbMovie['original_title']}");

                $movie = $this->movieFactory->fromTmdb(
                    $tmdbMovie,
                    stock: $this->getStock($tmdbMovie['vote_average']),
                    dailyRate: $this->getRate($tmdbMovie['vote_average'] ?? 0.0)
                );
                $this->movieService->saveMovie($movie);
                $moviesInserted++;
            }

            $page++;
        }
    }

    private function getStock(float $averageRating): int
    {
        return match (true) {
            $averageRating < 5 => 4,
            $averageRating < 7 => 6,
            default => 10
        };
    }

    private function getRate(float $averageRating): float
    {
        $rate = match (true) {
            $averageRating < 5 => 4,
            $averageRating < 7 => 6,
            default => 8
        };

        if (rand(0, 1) === 1) {
            $rate += .5;
        }

        return $rate;
    }
}
