<?php

namespace App\Chatbot\Functions;

use App\Chatbot\ActionType;
use App\Chatbot\ChatbotAction;
use App\Chatbot\ChatbotResponse;
use App\Chatbot\Contracts\ChatbotFunction;
use App\Factories\CustomerFactory;
use App\Models\Customer;
use App\Services\CustomerService;
use Illuminate\Support\Facades\Log;

class CreateCustomer implements ChatbotFunction
{
    public function __construct(
        private readonly CustomerService $service,
        private readonly CustomerFactory $factory,
    ) {}

    public function getIdentifier(): string
    {
        return 'handle_customer_creation';
    }

    public function getName(): string
    {
        return 'Create a New Customer';
    }

    public function getDescription(): string
    {
        return 'Handles new customer account creation requests. 
            Call this whenever a user wants to create a customer account.
            It should be called even if only some fields (like just name or email) are provided.
            Missing fields can be omitted from the arguments.';
    }

    public function getParameters(): array
{
    return [
        'name' => [
            'type' => 'string',
            'description' => 'The name of the customer (optional).',
        ],
        'email' => [
            'type' => 'string',
            'description' => 'The email of the customer (optional).',
        ],
        'phone' => [
            'type' => 'string',
            'description' => 'The phone number of the customer (optional).',
        ],
        'address' => [
            'type' => 'string',
            'description' => 'The address of the customer (optional).',
        ],
    ];
}

    public function getPromptExamples(): array
    {
        return [
            'Create a customer account with name John Doe, email john@doe.com, phone +4461243422, and address St. Not Here',
            'Create a customer account with name Mary Monroe, and phone +353 87635246'
        ];
    }

    public function execute(array $arguments): ChatbotResponse
    {
        try {
            if ($existingAccount = $this->service->findExistingCustomer($arguments)) {
                return new ChatbotResponse(
                    "An existing account already exist with the details provided. Click for more details.",
                    [
                        new ChatbotAction(
                            "Open '{$existingAccount->name}'",
                            ActionType::RedirectUser,
                            route('customers.edit', $existingAccount)
                        )
                    ]
                );
            }

            if (!$this->canCreateAccount($arguments)) {
                return new ChatbotResponse(
                    "The details provided are not sufficient. Click to create an account.",
                    [
                        new ChatbotAction(
                            "Create new customer accont",
                            ActionType::RedirectUser,
                            route('customers.create', $arguments)
                        )
                    ]
                );
            }

            $customer = $this->service->create($this->factory->make($arguments));
            request()->session()->flash('success', 'Customer created successfuly.');
            
            return new ChatbotResponse("Customer created successfuly", [
                new ChatbotAction(
                    "Open the new customer account",
                    ActionType::RedirectUser,
                    route('customers.edit', $customer)
                )
            ]);
        } catch (\Throwable $e) {
            Log::error('Error creating customer', [
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);
            return ChatbotResponse::errorProcessing();
        }
    }

    private function canCreateAccount(array $arguments): bool
    {
        $validator = $this->service->validate($arguments);

        return !$validator->fails();
    }
}
