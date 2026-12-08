<?php

namespace App\Services;

use App\Enums\DealStatus;
use Illuminate\Validation\ValidationException;

class DealService
{
    #[\NoDiscard('The returned deal status must be used.')]
    public function transitionTo(DealStatus $current, DealStatus $target): DealStatus
    {
        $allowed = match ($current) {
            DealStatus::New => [
                DealStatus::Qualified,
                DealStatus::Lost,
            ],

            DealStatus::Qualified => [
                DealStatus::Proposal,
                DealStatus::Lost,
            ],

            DealStatus::Proposal => [
                DealStatus::Negotiation,
                DealStatus::Lost,
            ],

            DealStatus::Negotiation => [
                DealStatus::Won,
                DealStatus::Lost,
            ],

            DealStatus::Won,
            DealStatus::Lost => [],
        };

        if (!in_array($target, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => 'Invalid deal status transition.'
            ]);
        }

        return $target;
    }
}