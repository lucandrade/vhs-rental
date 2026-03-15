<?php

namespace App\Chatbot\Functions;

use App\Chatbot\ActionType;
use App\Chatbot\ChatbotAction;
use App\Chatbot\ChatbotResponse;
use App\Chatbot\Contracts\ChatbotFunction;
use App\Services\MovieService;
use Illuminate\Support\Facades\Log;

class SearchMovies implements ChatbotFunction
{
    public function __construct(private MovieService $service) {}
    
    public function getIdentifier(): string
    {
        return 'search_movies';
    }

    public function getName(): string
    {
        return 'Search Movies';
    }

    public function getDescription(): string
    {
        return 'Searches for movies by title, release year, and/or genre. 
        Call this function whenever the user wants to find, search, or filter movies.
        Any of the parameters can be provided individually or together.
        All parameters are optional, but at least one should be included if available.';
    }

    public function getParameters(): array
    {
        return [
            'title' => [
                'type' => 'string',
                'description' => 'The movie title or partial title to search for (optional).'
            ],
            'year' => [
                'type' => 'integer',
                'description' => 'The release year of the movie (optional). Must be a 4-digit year like 1999.'
            ],
            'genre' => [
                'type' => 'string',
                'description' => 'The genre of the movie (optional). Example: Action, Comedy, Drama, Horror.'
            ],
        ];
    }

    public function getPromptExamples(): array
    {
        return [
            'Search for action movies.',
            'Find movies from 1999.',
            'Search for comedy movies from 2005.',
            'Find the movie Titanic.',
            'Show me horror movies from 1984.'
        ];
    }

    public function execute(array $arguments): ChatbotResponse
    {
        try {
            $filters = array_filter([
                'title' => $arguments['title'] ?? null,
                'year' => $arguments['year'] ?? null,
                'genre' => $arguments['genre'] ?? null,
            ]);

            if (!empty($filters['genre'])) {
                $foundGenre = $this->service->getGenre($filters['genre']);
                $filters['genre'] = $foundGenre?->id;
            }

            return new ChatbotResponse(
                "Showing movie search results.",
                [
                    new ChatbotAction(
                        "Open movie search results",
                        ActionType::RedirectUser,
                        route('movies.index', $filters)
                    )
                ]
            );
        } catch (\Throwable $e) {
            Log::error('Error searching movies', [
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);
            return ChatbotResponse::errorProcessing();
        }
    }
}
