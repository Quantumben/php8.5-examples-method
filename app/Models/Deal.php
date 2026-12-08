<?php

namespace App\Models;

use App\Enums\DealStatus;
use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    protected function casts(): array
    {
        return [
            'status' => DealStatus::class,
        ];
    }
}