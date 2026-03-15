<?php

namespace App\ValueObjects;

final class CustomerSearch
{
    public function __construct(
        public readonly ?string $name,
        public readonly ?string $phone,
        public readonly ?string $email,
        public readonly ?string $address,
    ) {}
}
