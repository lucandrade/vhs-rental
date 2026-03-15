<?php

namespace App\Chatbot\Functions;

use App\Chatbot\ActionType;
use App\Chatbot\ChatbotAction;
use App\Chatbot\ChatbotResponse;
use App\Chatbot\Contracts\ChatbotFunction;
use App\Models\Customer;

class OpenCustomer implements ChatbotFunction
{
    public function getIdentifier(): string
    {
        return 'open_customer';
    }

    public function getName(): string
    {
        return 'Open Customer Page';
    }

    public function getDescription(): string
    {
        return 'Finds a customer by name and open the page of that customer.';
    }

    public function getParameters(): array
    {
        return [
            'customer' => [
                'type' => 'string',
                'description' => 'The name of the customer.',
            ]
        ];
    }

    public function getPromptExamples(): array
    {
        return [
            'Open the customer John Doe',
            'Go to the customer Mary Monroe'
        ];
    }

    public function execute(array $arguments): ChatbotResponse
    {
        if (!array_key_exists('customer', $arguments) || empty($arguments['customer'])) {
            return ChatbotResponse::text("The customer name must be provided");
        }

        $customer = Customer::query()
            ->where('name', $arguments['customer'])
            ->first();
        
        if ($customer) {
            return new ChatbotResponse(
                "customer '{$customer->name}' found. Redirecting...",
                [
                    new ChatbotAction(
                        "Open '{$customer->name}'",
                        ActionType::RedirectUser,
                        url("/customers/{$customer->id}/edit")
                    )
                ]
            );
        }

        $customers = Customer::query()
            ->where('name', 'like', "%{$arguments['customer']}%")
            ->take(5)
            ->get();

        if (!$customers->isEmpty()) {
            return new ChatbotResponse(
                "{$customers->count()} customers found with the name '{$arguments['customer']}'",
                $customers->map(fn ($customer) => new ChatbotAction(
                    "Open '{$customer->name}'",
                    ActionType::RedirectUser,
                    url("/customers/{$customer->id}/edit")
                ))->toArray()
            );
        }
        
        return ChatbotResponse::text("No customers found with the name '{$arguments['customer']}'");
    }
}
