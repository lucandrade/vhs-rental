<?php

namespace App\Chatbot\Functions;

use App\Chatbot\ActionType;
use App\Chatbot\ChatbotAction;
use App\Chatbot\ChatbotResponse;
use App\Chatbot\Contracts\ChatbotFunction;
use App\Models\Movie;
use Illuminate\Support\Facades\Log;

class OpenMovie implements ChatbotFunction
{
    public function getIdentifier(): string
    {
        return 'open_movie';
    }

    public function getName(): string
    {
        return 'Open Movie Page';
    }

    public function getDescription(): string
    {
        return 'Finds a movie by name and open the page of that movie.';
    }

    public function getParameters(): array
    {
        return [
            'movie' => [
                'type' => 'string',
                'description' => 'The name of the movie.',
            ]
        ];
    }

    public function getPromptExamples(): array
    {
        return [
            'Open the movie The Matrix',
            'Go to the movie Toy Story 5'
        ];
    }

    public function execute(array $arguments): ChatbotResponse
    {
        if (!array_key_exists('movie', $arguments) || empty($arguments['movie'])) {
            return ChatbotResponse::text("The movie name must be provided");
        }

        try {
            $movie = Movie::query()
                ->where('title', $arguments['movie'])
                ->first();
            
            if ($movie) {
                return new ChatbotResponse(
                    "Movie '{$movie->title}' found. Redirecting...",
                    [
                        new ChatbotAction(
                            "Open '{$movie->title}'",
                            ActionType::RedirectUser,
                            url("/movie/{$movie->id}")
                        )
                    ]
                );
            }

            $movies = Movie::query()
                ->where('title', 'like', "%{$arguments['movie']}%")
                ->take(2)
                ->get();
            
            if ($movies->count() === 1) {
                $movie = $movies->first();

                return new ChatbotResponse(
                    "{$movies->count()} Movies found that contains '{$arguments['movie']}'",
                    [
                        new ChatbotAction(
                            "Open '{$movie->title}'",
                            ActionType::RedirectUser,
                            url("/movie/{$movie->id}")
                        )
                    ]
                );
            }

            if ($movies->count() > 1) {
                return new ChatbotResponse(
                    "{$movies->count()} Movies found that contains '{$arguments['movie']}'",
                    [
                        new ChatbotAction(
                            "Search Movies",
                            ActionType::RedirectUser,
                            route('movies.index', ['title' => $arguments['movie']])
                        )
                    ]
                );
            }
            
            return ChatbotResponse::text("No movies found with '{$arguments['movie']}'");
        } catch (\Throwable $e) {
            Log::error('Error opening movie', [
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);
            return ChatbotResponse::errorProcessing();
        }
    }
}
