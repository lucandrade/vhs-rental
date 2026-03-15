<?php

namespace App\Repositories;

use App\Factories\MovieFactory;
use App\Models\Genre;
use App\Models\Movie;
use App\ValueObjects\MovieSearch;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class MovieRepository {
    public function __construct(
        private readonly Movie $model,
        private readonly Genre $genreModel,
        private readonly MovieFactory $factory,
    ) {}

    public function findAndLock(int $movieId): ?Movie
    {
        return $this->lockForUpdate()->find($movieId);
    }

    public function getByTmdbId(string $tmdbId): ?Movie
    {
        return $this->model->query()->where('tmdb_id', $tmdbId)->first();
    }

    public function listGenre(): Collection
    {
        return $this->genreModel->query()->get();
    }

    public function getGenre(string $genre): ?Genre
    {
        return $this
            ->genreModel
            ->query()
            ->whereRaw('lower(name) like ?', ['%' . strtolower($genre) . '%'])
            ->first();
    }

    public function save(Movie $movie): Movie
    {
        return DB::transaction(function () use ($movie) {
            $model = $this->model->firstOrCreate([
                'tmdb_id' => $movie->tmdb_id,
            ], [
                'title' => $movie->title,
                'overview' => $movie->overview,
                'poster_url' => $movie->poster_url,
                'year' => $movie->year,
                'daily_rate' => $movie->daily_rate,
                'stock' => $movie->stock,
            ]);

            $model->genres()->sync(
                array_map(fn ($genre) => $genre->id, $movie->genres)
            );

            return $model;
        });
    }

    public function search(MovieSearch $search): Paginator
    {
        return $this
            ->model
            ->query()
            ->select('movies.*')
            ->when($search->title, fn (Builder $query) => $query->where('title', 'like', "%{$search->title}%"))
            ->when($search->year, fn (Builder $query) => $query->where('year', $search->year))
            ->when($search->genre, fn (Builder $query) => $query->whereHas('genres', fn (Builder $query) => $query->where('id', $search->genre)))
            ->paginate()
            ->withQueryString();
    }

    public function listAvailable(): Collection
    {
        return $this
            ->model
            ->query()
            ->where('stock', '>', 0)
            ->orderBy('title')
            ->get();
    }
}
