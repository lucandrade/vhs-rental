<?php

namespace App\Chatbot;

final class ChatbotResponse
{
    public function __construct(
        public readonly string $text,
        public readonly array $actions,
    ) {}

    public static function text(string $text): self
    {
        return new self($text, []);
    }

    public static function errorProcessing(): self
    {
        return self::text('Error processing your request.');
    }
}
