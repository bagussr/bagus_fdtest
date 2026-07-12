<?php

use App\Models\User;

test('verification screen route is not available', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/verify-email');

    $response->assertNotFound();
});

test('unverified users can access dashboard directly', function () {
    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk();
});
