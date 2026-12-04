<?php

use App\Models\Admin;
use App\Models\Order;
use App\Models\Restaurant;

it('shows restaurant administrators only orders for their restaurant', function () {
    $restaurant = Restaurant::factory()->create();
    $otherRestaurant = Restaurant::factory()->create();
    $admin = Admin::factory()->create(['restaurant_id' => $restaurant->id]);

    $orders = collect([$restaurant, $otherRestaurant])->map(function (Restaurant $restaurant) {
        $branch = $restaurant->branches()->create(['name' => 'Main']);

        return Order::create([
            'restaurant_id' => $restaurant->id,
            'branch_id' => $branch->id,
            'customer_name' => 'Test Customer',
            'customer_phone' => '01000000000',
            'payment_method' => 'COD',
            'order_type' => 'pickup',
        ]);
    });

    $this->actingAs($admin, 'admin')
        ->get(route('dashboard.orders.index'))
        ->assertOk()
        ->assertViewHas('orders', fn ($page) => $page->getCollection()->modelKeys() === [$orders->first()->id]);
});
