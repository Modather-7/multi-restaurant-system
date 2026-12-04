<?php

namespace App\Repositories\Cart;

use App\Models\Branch;
use App\Models\Product;
use Illuminate\Support\Collection;

interface CartRepository
{
    public function get(bool $lock = false): Collection;

    public function count(?Branch $branch = null): int;

    public function add(Product $product, $quantity = 1, $notes = null);

    public function update($id, $quantity);

    public function delete($id);

    public function empty();

    public function total();
}
