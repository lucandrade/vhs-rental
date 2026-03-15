<?php

namespace App\Factories;

use App\Repositories\GenreRepository;
use App\Models\Genre;
use App\Models\Movie;
use Carbon\Carbon;

final class MovieFactory
{
    public function __construct(
        private readonly GenreRepository $genreRepository,
    ) {}

    public function fromTmdb(array $tmdbMovie, int $stock, float $dailyRate): Movie
    {
        $movie = new Movie();
        $movie->fill([
            'tmdb_id' => $tmdbMovie['id'],
            'title' => $tmdbMovie['original_title'],
            'overview' => $tmdbMovie['overview'],
            'poster_url' => config('services.tmdb.poster_path') . $tmdbMovie['poster_path'],
            'year' => $this->getTmdbYear($tmdbMovie),
            'genres' => $this->getTmdbGenres($tmdbMovie),
            'daily_rate' => $dailyRate,
            'stock' => $stock
        ]);

        return $movie;
    }

    private function getTmdbGenres(array $tmdbMovie): array
    {
        if (!array_key_exists('genres', $tmdbMovie) || !is_array($tmdbMovie['genres'])) {
            return [];
        }

        return array_map(fn (array $tmdbGenre) => $this->genreRepository->save($tmdbGenre['name']), $tmdbMovie['genres']);
    }

    private function getTmdbYear(array $tmdbMovie): int
    {
        try {
            return Carbon::parse($tmdbMovie['release_date'])->format('Y');
        } catch (\Throwable $e) {
            // Skipping parsing issues
        }

        return 0;
    }
}
