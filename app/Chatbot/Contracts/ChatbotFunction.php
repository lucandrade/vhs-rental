<?php

namespace App\Chatbot\Contracts;

use App\Chatbot\ChatbotResponse;

interface ChatbotFunction
{
    public function getIdentifier(): string;
    public function getName(): string;
    public function getDescription(): string;
    public function getParameters(): array;
    public function getPromptExamples(): array;
    public function execute(array $arguments): ChatbotResponse;
}
