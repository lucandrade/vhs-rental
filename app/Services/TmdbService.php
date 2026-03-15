<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TmdbService
{
    private const BASE_URL = 'https://api.themoviedb.org/3/';

    public function fetchMovie(string $tmdbId): array
    {
        $response = Http::get(
            sprintf("%smovie/%s", self::BASE_URL, $tmdbId),
            ['api_key' => config('services.tmdb.key')]
        );

        return $response->json();
    }

    public function fetchPopular(int $page): array
    {
        $response = Http::get(
            sprintf("%smovie/popular", self::BASE_URL),
            [
                'api_key' => config('services.tmdb.key'),
                'page' => $page
            ]
        );

        if ($response->successful()) {
            return $response->json('results');
        }

        return [];
    }
}
