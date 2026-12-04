<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get('/en/login');

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post('/en/login', [
        'email' => $user->email,
        'password' => '12345678',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('profile.edit'));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->from('/en/login')->post('/en/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->from('/en/login')->post('/en/logout');

    $this->assertGuest();
    $response->assertRedirect('/en/login');
});
