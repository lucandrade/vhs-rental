<?php

namespace App\ValueObjects;

final class MovieSearch
{
    public function __construct(
        public readonly ?string $title,
        public readonly ?string $year,
        public readonly ?int $genre,
    ) {}
}
