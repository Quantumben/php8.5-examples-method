<?php

namespace App\Services;

use Illuminate\Support\Str;

class ContactService
{
    public function normalizeEmail(string $email): string
    {
        return $email
            |> trim(...)
            |> strtolower(...);
    }

    public function normalizeName(string $name): string
    {
        return $name
            |> trim(...)
            |> Str::squish(...)
            |> Str::title(...);
    }
}