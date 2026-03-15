<?php

namespace App\Repositories;

use App\Models\Genre;

final class GenreRepository {
    public function __construct(
        private readonly Genre $model
    ) {}

    public function getByName(string $name): ?Genre
    {
        return $this->model->query()->where('name', $name)->first();
    }

    public function save(string $genre): Genre
    {
        return $this->model->firstOrCreate([
            'name' => $genre
        ]);
    }
}
