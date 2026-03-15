<?php

namespace App\Chatbot\Functions;

use App\Chatbot\ActionType;
use App\Chatbot\AvailableChatbotFunctions;
use App\Chatbot\ChatbotAction;
use App\Chatbot\ChatbotResponse;
use App\Services\ChatbotService;
use App\Chatbot\Contracts\ChatbotFunction;

class Help implements ChatbotFunction
{
    public function __construct(private readonly ChatbotService $chatbotService) {}

    public function getIdentifier(): string
    {
        return 'help';
    }

    public function getName(): string
    {
        return 'Help';
    }

    public function getDescription(): string
    {
        return 'Lists all chatbot functionalities';
    }

    public function getParameters(): array
    {
        return [
            'function' => [
                'type' => 'string',
                'description' => 'The name of the function the user needs help with',
            ]
        ];
    }

    public function getPromptExamples(): array
    {
        return [
            'What can I do in the system?',
            'How does the function "Open Movie" works?'
        ];
    }

    public function execute(array $arguments): ChatbotResponse
    {
        $functions = array_filter($this->chatbotService->listFunctions(), fn ($function) => $function->getIdentifier() !== $this->getIdentifier());
        $selectedFunction = null;

        if (array_key_exists('function', $arguments) && !empty($arguments['function'])) {
            foreach ($functions as $function) {
                if (in_array($arguments['function'], [$function->getName(), $function->getIdentifier()])) {
                    $selectedFunction = $function;
                    break;
                }
            }
        }

        if ($selectedFunction) {
            return new ChatbotResponse(
                "Help for '{$function->getName()}'",
                [
                    new ChatbotAction(
                        label: 'More Details',
                        type: ActionType::ShowContent,
                        data: view('chatbot.function-details', ['function' => $function])->render()
                    )
                ]
            );
        }

        return new ChatbotResponse(
            "These are all functions available via Chatbot. Click for more details.",
            array_map(fn (ChatbotFunction $function) => new ChatbotAction(
                label: $function->getName(),
                type: ActionType::CallFunction,
                data: [
                    'chatbot_function' => 'help',
                    'params' => [
                        'function' => $function->getIdentifier()
                    ]
                ]
            ), $functions)
        );
    }
}
