<?php

namespace App\ValueObjects;

use InvalidArgumentException;

final readonly class Money
{
    public function __construct(public int $amount, public string $currency)
    {
        self::validateAmount($amount);
    }

    #[\NoDiscard]
    public function withAmount(int $amount): self
    {
        self::validateAmount($amount);

        return clone($this, [
            'amount' => $amount
        ]);
    }

    #[\NoDiscard]
    public function subtract(int $amount): self
    {
        self::validateAmount($amount);

        return $this->withAmount(
            $this->amount - $amount
        );
    }

    private static function validateAmount(int $amount): void
    {
        if ($amount < 0) {
            throw new InvalidArgumentException(
                'Amount cannot be negative.'
            );
        }
    }
}