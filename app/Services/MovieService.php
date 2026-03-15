<?php

namespace App\Services;

use App\Models\Genre;
use App\Models\Movie;
use App\Repositories\GenreRepository;
use App\Repositories\MovieRepository;
use App\ValueObjects\MovieSearch;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Collection;

class MovieService
{
    public function __construct(
        private readonly GenreRepository $genreRepository,
        private readonly MovieRepository $movieRepository,
    ) {}

    public function saveMovie(Movie $movie): Movie
    {
        return $this->movieRepository->save($movie);
    }

    public function listGenre(): Collection
    {
        return $this->movieRepository->listGenre();
    }

    public function getGenre(string $genre): ?Genre
    {
        return $this->movieRepository->getGenre($genre);
    }
    
    public function search(MovieSearch $search): Paginator
    {
        return $this->movieRepository->search($search);
    }

    public function listAvailable(): Collection
    {
        return $this->movieRepository->listAvailable();
    }
}
