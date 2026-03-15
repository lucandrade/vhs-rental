<?php

namespace App\Services;

use App\Chatbot\ChatbotEngine;
use App\Chatbot\ChatbotResponse;
use App\Chatbot\Contracts\ChatbotFunction;
use App\Chatbot\Functions;

class ChatbotService
{
    private const AVAILABLE_FUNCTIONS = [
        Functions\ListRentalsDue::class,
        Functions\OpenMovie::class,
        Functions\SearchMovies::class,
        Functions\OpenCustomer::class,
        Functions\CreateCustomer::class,
        Functions\SearchCustomers::class,
        Functions\Help::class,
    ];

    public function __construct(
        private readonly ChatbotEngine $engine,
    ) {}

    public function listFunctions(): array
    {
        return array_map(fn (string $functionName) => app($functionName), self::AVAILABLE_FUNCTIONS);
    }

    public function processPrompt(string $prompt): ChatbotResponse
    {
        $this->engine->registerFunctions(array_map(fn (string $functionName) => app($functionName), self::AVAILABLE_FUNCTIONS));
        return $this->engine->processPrompt($prompt);
    }

    public function callFunction(string $functionName, array $arguments): ?ChatbotResponse
    {
        foreach (self::AVAILABLE_FUNCTIONS as $functionClass) {
            $function = app($functionClass);

            if ($function->getIdentifier() === $functionName) {
                return $function->execute($arguments);
            }
        }

        return null;
    }
}
