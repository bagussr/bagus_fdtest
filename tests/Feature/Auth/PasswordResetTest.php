<?php

use App\Models\User;
use Illuminate\Support\Str;

test('reset password link screen can be rendered', function () {
    $response = $this->get('/forgot-password');

    $response->assertStatus(200);
});

test('reset password link can be requested', function () {
    $user = User::factory()->create();

    $response = $this->post('/forgot-password', ['email' => $user->email]);

    $response->assertRedirect();

    $redirectUrl = $response->headers->get('Location');

    expect($redirectUrl)
        ->toContain('/reset-password/')
        ->toContain('email='.urlencode($user->email));
});

test('reset password screen can be rendered', function () {
    $user = User::factory()->create();

    $response = $this->post('/forgot-password', ['email' => $user->email]);
    $redirectUrl = $response->headers->get('Location');

    $response = $this->get($redirectUrl);

    $response->assertStatus(200);
});

test('password can be reset with valid token', function () {
    $user = User::factory()->create();

    $response = $this->post('/forgot-password', ['email' => $user->email]);
    $resetPath = parse_url($response->headers->get('Location'), PHP_URL_PATH);
    $token = Str::after($resetPath, '/reset-password/');

    $response = $this->post('/reset-password', [
        'token' => $token,
        'email' => $user->email,
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('login'));
});

test('reset password requires an existing email', function () {
    $response = $this->from('/forgot-password')->post('/forgot-password', [
        'email' => 'missing@example.com',
    ]);

    $response
        ->assertRedirect('/forgot-password')
        ->assertSessionHasErrors('email');
});
