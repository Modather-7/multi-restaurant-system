<?php

use App\Models\Restaurant;

it('lists active restaurants on the home page', function () {
    $restaurant = Restaurant::factory()->create(['name' => 'Open Restaurant']);
    Restaurant::factory()->create(['name' => 'Closed Restaurant', 'status' => 'inactive']);

    $this->get('/')
        ->assertOk()
        ->assertSee(route('restaurant.home', ['restaurant' => $restaurant->slug]))
        ->assertSee('Open Restaurant')
        ->assertDontSee('Closed Restaurant');
});

it('renders the restaurant home page', function () {
    $restaurant = Restaurant::factory()->create();

    $this->get(route('restaurant.home', [
        'locale' => 'en',
        'restaurant' => $restaurant->slug,
    ]))->assertOk();
});
