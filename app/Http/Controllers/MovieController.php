<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Services\MovieService;
use App\Services\RentalService;
use App\ValueObjects\MovieSearch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MovieController extends Controller
{
    public function __construct(
        private readonly MovieService $movieService,
        private readonly RentalService $rentalService,
    ) {}

    public function index(Request $request)
    {
        $movies = [];
        $genres = [];

        try {
            $movies = $this->movieService->search(
                new MovieSearch(
                    $request->get('title'),
                    $request->get('year'),
                    $request->has('genre') ? intval($request->get('genre')) : null
                )
            );
            $genres = $this->movieService->listGenre();
        } catch (\Throwable $e) {
            Log::error('Error fetching movies', [
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);
        }

        return view('movies.index', compact('movies', 'genres'));
    }

    public function show(Movie $movie)
    {
        $rentals = $this->rentalService->listByMovie($movie->id);
        return view('movies.show', compact('movie', 'rentals'));
    }
}
