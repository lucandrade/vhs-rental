<?php

namespace App\Chatbot;

use App\Chatbot\Contracts\ChatbotFunction;
use Illuminate\Support\Facades\Log;
use OpenAI\Client;

class ChatbotEngine
{
    protected array $functions = [];
    protected Client $openai;

    public function __construct(Client $openai)
    {
        $this->openai = $openai;
    }

    public function registerFunctions(array $functions): void
    {
        foreach ($functions as $function) {
            if (array_key_exists($function->getIdentifier(), $this->functions)) {
                continue;
            }

            $this->functions[$function->getIdentifier()] = $function;
        }
    }

    public function processPrompt(string $prompt): ChatbotResponse
    {
        $response = $this->openai->chat()->create([
            'model' => 'gpt-4o',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are an assistant inside a business application. 
                    When a user intent matches a function, you MUST call the appropriate function.
                    Today\'s date is ' . now()->format('Y-m-d') . '.
                    For customer creation, call the function even if only partial data is provided.'
                ],
                ['role' => 'user', 'content' => $prompt],
            ],
            'tools' => $this->buildOpenAITools(),
            'tool_choice' => 'auto',
        ]);

        $message = $response->choices[0]->message;

        if (!empty($message->toolCalls)) {
            $toolCall = $message->toolCalls[0];
            $functionName = $toolCall->function->name;
            $arguments = json_decode($toolCall->function->arguments, true);

            // Found a match
            if (isset($this->functions[$functionName])) {
                return $this->functions[$functionName]->execute($arguments);
            }
        }

        if (isset($this->functions['help'])) {
            return $this->functions['help']->execute([]);
        }

        return ChatbotResponse::text("I'm not sure how to help with that. Try asking for a list of commands!");
    }

    protected function buildOpenAITools(): array
    {
        $tools = [];
        
        foreach ($this->functions as $name => $func) {
            $tools[] = [
                'type' => 'function',
                'function' => [
                    'name' => $name,
                    'description' => $func->getDescription(),
                    'parameters' => [
                        'type' => 'object',
                        'properties' => $func->getParameters(),
                        'required' => [],
                    ],
                ]
            ];
        }
        
        return $tools;
    }
}
