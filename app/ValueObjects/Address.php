<?php

namespace App\ValueObjects;

final readonly class Address
{
    public function __construct(
        public string $street,
        public string $city,
        public string $state,
        public string $country
    ) {}

    #[\NoDiscard]
    public function withLocation(string $city, string $state): self
    {
        return clone($this, [
            'city' => $city,
            'state' => $state
        ]);
    }
}