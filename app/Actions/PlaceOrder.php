<?php

namespace App\Actions;

use App\Events\OrderCreated;
use App\Models\Branch;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Repositories\Cart\CartRepository;
use Illuminate\Support\Facades\DB;

class PlaceOrder
{
    public function __construct(private CartRepository $cart) {}

    public function handle(Branch $branch, array $data, ?int $userId): ?Order
    {
        return DB::transaction(function () use ($branch, $data, $userId) {
            $items = $this->cart->get(lock: true);

            if ($items->isEmpty()) {
                return null;
            }

            $order = Order::create([
                'restaurant_id' => $branch->restaurant_id,
                'branch_id' => $branch->id,
                'user_id' => $userId,
                'order_type' => $data['order_type'],
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'] ?? null,
                'customer_phone' => $data['customer_phone'],
                'payment_method' => 'COD',
            ]);

            if ($data['order_type'] === 'delivery') {
                $order->address()->create([
                    'delivery_area_id' => $data['delivery_area_id'],
                    'street_address' => $data['street_address'],
                ]);
            }

            OrderItem::insert($items->map(fn (Cart $item) => [
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'price' => $item->product->selling_price,
                'quantity' => $item->quantity,
                'notes' => $item->notes,
            ])->all());

            $this->cart->empty();
            OrderCreated::dispatch($order);

            return $order;
        }, 3);
    }
}
