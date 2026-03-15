<?php

namespace App\Chatbot\Functions;

use App\Chatbot\ActionType;
use App\Chatbot\ChatbotAction;
use App\Chatbot\ChatbotResponse;
use App\Chatbot\Contracts\ChatbotFunction;

class SearchCustomers implements ChatbotFunction
{
    public function getIdentifier(): string
    {
        return 'search_customers';
    }

    public function getName(): string
    {
        return 'Search Customers';
    }

    public function getDescription(): string
    {
        return 'Searches for customers by name, email, phone number, or address. 
        Call this function whenever the user wants to find or filter customers.
        All parameters are optional and may be partially filled.
        Name should match both first name and surname in a single field.
        Address is a single text field and may contain partial values.';
    }

    public function getParameters(): array
    {
        return [
            'name' => [
                'type' => 'string',
                'description' => 'The full or partial name of the customer (first name and/or surname). Example: "John", "John Doe", or "Doe". Optional.'
            ],
            'email' => [
                'type' => 'string',
                'description' => 'The full or partial email address of the customer. Optional.'
            ],
            'phone' => [
                'type' => 'string',
                'description' => 'The full or partial phone number of the customer. Optional.'
            ],
            'address' => [
                'type' => 'string',
                'description' => 'The full or partial address of the customer. Optional.'
            ],
        ];
    }

    public function getPromptExamples(): array
    {
        return [
            'Find customer John Doe.',
            'Search customers named Sarah.',
            'Find customers with email gmail.com.',
            'Search customers with phone number 087.',
            'Find customers living in Dublin.',
            'Search for customer john@gmail.com.'
        ];
    }

    public function execute(array $arguments): ChatbotResponse
    {
        // Remove empty values
        $filters = array_filter([
            'name'    => $arguments['name'] ?? null,
            'email'   => $arguments['email'] ?? null,
            'phone'   => $arguments['phone'] ?? null,
            'address' => $arguments['address'] ?? null,
        ]);

        if (empty($filters)) {
            return new ChatbotResponse(
                "Please provide at least one search filter such as name, email, phone number, or address."
            );
        }

        return new ChatbotResponse(
            "Showing customer search results.",
            [
                new ChatbotAction(
                    "Open customer search results",
                    ActionType::RedirectUser,
                    route('customers.index', $filters)
                )
            ]
        );
    }
}