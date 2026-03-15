<?php

namespace App\ValueObjects;

use DateTime;

final class RentalSearch
{
    public function __construct(
        public readonly ?DateTime $fromDate,
        public readonly ?DateTime $toDate,
    ) {}
}
