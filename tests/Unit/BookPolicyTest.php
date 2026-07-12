<?php

use App\Models\Book;
use App\Models\User;
use App\Policies\BookPolicy;

test('book policy allows owners and blocks non owners', function () {
    $owner = User::factory()->make(['id' => 1]);
    $other = User::factory()->make(['id' => 2]);

    $book = new Book(['user_id' => 1]);

    $policy = new BookPolicy();

    expect($policy->view($owner, $book))->toBeTrue();
    expect($policy->update($owner, $book))->toBeTrue();
    expect($policy->delete($owner, $book))->toBeTrue();

    expect($policy->view($other, $book))->toBeFalse();
    expect($policy->update($other, $book))->toBeFalse();
    expect($policy->delete($other, $book))->toBeFalse();
});
