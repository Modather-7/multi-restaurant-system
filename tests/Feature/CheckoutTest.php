<?php

use App\Models\Restaurant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->restaurant = Restaurant::factory()->create();
    $this->branch = $this->restaurant->branches()->create(['name' => 'Main']);
    $this->otherBranch = $this->restaurant->branches()->create(['name' => 'Second']);
    $this->branchRoutes = [
        'locale' => 'en',
        'restaurant' => $this->restaurant->slug,
        'branch' => $this->branch->name,
    ];
    $this->checkoutUrl = route('restaurant.checkout', $this->branchRoutes);
    $this->withCookies([
        "res_{$this->restaurant->id}_branch" => (string) $this->branch->id,
        'cart_id' => (string) Str::uuid(),
    ]);

    $this->deliveryDetails = [
        'order_type' => 'delivery',
        'customer_name' => 'Test Customer',
        'customer_phone' => '01000000000',
        'street_address' => '12 Main Street',
        'payment_method' => 'cod',
    ];
});

it('stores the cart selling price and clears the cart after checkout', function () {
    $area = $this->branch->deliveryAreas()->create(['name' => 'Central', 'delivery_fee' => 20]);
    $product = $this->restaurant->products()->create([
        'name' => 'Lunch',
        'ingredients' => 'Rice and vegetables',
        'price' => 100,
        'compare_price' => 75,
    ]);
    $this->branch->products()->attach($product, ['availability' => 'available']);

    $this->post(route('restaurant.cart.store', $this->branchRoutes), [
        'product_id' => $product->id,
        'quantity' => 2,
    ])->assertRedirect(route('restaurant.menu.index', $this->branchRoutes));

    $homeUrl = route('restaurant.home', [
        'locale' => 'en',
        'restaurant' => $this->restaurant->slug,
    ]);
    $this->get($homeUrl)->assertOk()->assertSee('id="cart-badge-nav">2</span>', false);

    $this->get($this->checkoutUrl)->assertOk();

    $this->post($this->checkoutUrl, $this->deliveryDetails + ['delivery_area_id' => $area->id])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', 'Your order was placed successfully.')
        ->assertRedirect($homeUrl);

    $this->assertDatabaseHas('orders', ['branch_id' => $this->branch->id, 'customer_email' => null]);
    $this->assertDatabaseHas('order_addresses', ['delivery_area_id' => $area->id]);
    $this->assertDatabaseHas('order_items', ['product_id' => $product->id, 'price' => 75, 'quantity' => 2]);
    $this->assertDatabaseCount('carts', 0);
});

it('validates the delivery area against the selected branch', function () {
    $area = $this->otherBranch->deliveryAreas()->create(['name' => 'West', 'delivery_fee' => 20]);

    $this->post($this->checkoutUrl, $this->deliveryDetails + ['delivery_area_id' => $area->id])
        ->assertSessionHasErrors('delivery_area_id');

    $this->assertDatabaseCount('orders', 0);
});

it('redirects to branch selection when the checkout URL names a different branch', function () {
    $this->get(route('restaurant.checkout', array_replace($this->branchRoutes, ['branch' => $this->otherBranch->name])))
        ->assertRedirect(route('restaurant.branches', [
            'locale' => 'en',
            'restaurant' => $this->restaurant->slug,
        ]));
});

it('renders branch products and queries the cart badge once', function () {
    $category = $this->restaurant->categories()->create(['name' => 'Lunch Menu']);
    $product = $this->restaurant->products()->create([
        'name' => 'Crispy Chicken',
        'category_id' => $category->id,
        'ingredients' => 'Chicken',
        'price' => 100,
    ]);
    $this->branch->products()->attach($product);

    DB::enableQueryLog();
    try {
        $this->get(route('restaurant.menu.index', $this->branchRoutes))
            ->assertOk()
            ->assertSee('Crispy Chicken');

        $badgeQueries = collect(DB::getQueryLog())
            ->filter(fn (array $query) => str_contains($query['query'], 'from "carts"'));

        expect($badgeQueries)->toHaveCount(1);
    } finally {
        DB::disableQueryLog();
        DB::flushQueryLog();
    }
});
