<?php

namespace App\Chatbot;

final class ChatbotAction
{
    public function __construct(
        public readonly string $label,
        public readonly ActionType $type,
        public readonly mixed $data,
    ) {}
}
