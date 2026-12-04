<?php

namespace App\Helpers;

use App\Models\Branch;
use App\Repositories\Cart\CartRepository;

class CartCounter
{
    public static function count(?Branch $branch = null): int
    {
        return app(CartRepository::class)->count($branch);
    }
}
