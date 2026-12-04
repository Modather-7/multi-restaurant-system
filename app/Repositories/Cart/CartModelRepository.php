<?php

namespace App\Repositories\Cart;

use App\Models\Branch;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CartModelRepository implements CartRepository
{
    private ?Collection $items = null;

    private ?int $quantity = null;

    public function get(bool $lock = false): Collection
    {
        if (Cart::currentCookieId() === null) {
            return collect();
        }

        if ($lock || $this->items === null) {
            $this->items = $this->query()->whereHas('product')->with('product')
                ->when($lock, fn (Builder $query) => $query->lockForUpdate())
                ->get();
        }

        return $this->items;
    }

    public function count(?Branch $branch = null): int
    {
        if (Cart::currentCookieId() === null) {
            return 0;
        }

        if ($branch !== null && request()->route('branch') === null) {
            return (int) Cart::query()->forRestaurant()->where('branch_id', $branch->id)
                ->whereHas('product')->sum('quantity');
        }

        return $this->quantity ??= (int) ($this->items?->sum('quantity')
            ?? $this->query()->whereHas('product')->sum('quantity'));
    }

    public function add(Product $product, $quantity = 1, $notes = null): Cart
    {
        Cart::getCookieId();

        $item = $this->query()->firstOrCreate(['product_id' => $product->id], [
            'user_id' => Auth::id(),
            'restaurant_id' => request()->route('restaurant')->id,
            'branch_id' => request()->route('branch')->id,
            'quantity' => $quantity,
            'notes' => $notes,
        ]);

        if (! $item->wasRecentlyCreated) {
            $item->increment('quantity', $quantity, $notes ? ['notes' => $notes] : []);
        }

        $this->reset();
        return $item;
    }

    public function update($id, $quantity): void
    {
        $this->query()->whereKey($id)->update(['quantity' => $quantity]);
        $this->reset();
    }

    public function delete($id): void
    {
        $this->query()->whereKey($id)->delete();
        $this->reset();
    }

    public function empty(): void
    {
        $this->query()->delete();
        $this->reset();
    }

    public function total(): float
    {
        return $this->get()->sum(fn (Cart $item) => $item->quantity * $item->product->selling_price);
    }

    private function query(): Builder
    {
        return Cart::query()->forRestaurant()->forBranch();
    }

    private function reset(): void
    {
        $this->items = null;
        $this->quantity = null;
    }
}
