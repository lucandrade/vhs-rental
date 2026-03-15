<?php

namespace App\Chatbot\Functions;

use App\Chatbot\ActionType;
use App\Chatbot\ChatbotAction;
use App\Chatbot\ChatbotResponse;
use App\Chatbot\Contracts\ChatbotFunction;
use Carbon\Carbon;

class ListRentalsDue implements ChatbotFunction
{
    public function getIdentifier(): string
    {
        return 'list_rentals_due';
    }

    public function getName(): string
    {
        return 'List Rentals Due';
    }

    public function getDescription(): string
    {
        return 'Finds and returns a list of all VHS movie rentals that are due to be returned on a specific date.';
    }

    public function getParameters(): array
    {
        return [
            'from_date' => [
                'type' => 'string',
                'description' => 'Start date of the due date range in YYYY-MM-DD format. 
                Must be calculated from relative expressions using today\'s date.'
            ],
            'to_date' => [
                'type' => 'string',
                'description' => 'End date of the due date range in YYYY-MM-DD format.
                If the user provides only one date, this must be the same as from_date.'
            ],
        ];
    }

    public function getPromptExamples(): array
    {
        return [
            'List all rentals due today.',
            'What rentals are due tomorrow?',
            'List rentals due in 2 weeks.',
            'Show rentals due next week.',
            'List rentals due between 2026-03-01 and 2026-03-10.',
            'Show me rentals due from March 1st to March 10th.'
        ];
    }

    public function execute(array $arguments): ChatbotResponse
    {
        try {
            $from = now();
            $to = now();

            try {
                if (!empty($arguments['from_date'])) {
                    $from = Carbon::parse($arguments['from_date']);
                }

                if (!empty($arguments['to_date'])) {
                    $to = Carbon::parse($arguments['to_date']);
                }
            } catch (\Throwable $e) {
                // silently fallback to today
            }

            return new ChatbotResponse("Redirecting to rentals page", [
                new ChatbotAction(
                    "Open rentals page",
                    ActionType::RedirectUser,
                    route('rentals.index', [
                        'from_date' => $from->format('Y-m-d'),
                        'to_date'   => $to->format('Y-m-d'),
                    ])
                )
            ]);
        } catch (\Throwable $e) {
            Log::error('Error listing rentals', [
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);
            return ChatbotResponse::errorProcessing();
        }
    }
}
