<?php

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function verifiedUser(): User
{
    return User::factory()->create([
        'email_verified_at' => now(),
    ]);
}

test('verified user can create a book', function () {
    Storage::fake('public');

    $user = verifiedUser();

    $response = $this->actingAs($user)->post(route('books.store'), [
        'title' => 'Clean Architecture',
        'author' => 'Robert C. Martin',
        'description' => 'A book about software architecture.',
        'rating' => 5,
        'cover' => UploadedFile::fake()->image('cover.jpg'),
    ]);

    $response->assertRedirect(route('books.index'));

    $this->assertDatabaseHas('books', [
        'user_id' => $user->id,
        'title' => 'Clean Architecture',
        'author' => 'Robert C. Martin',
        'rating' => 5,
    ]);

    $book = Book::first();

    expect($book->cover_path)->not->toBeNull();
    Storage::disk('public')->assertExists($book->cover_path);
});

test('user cannot update another users book', function () {
    $owner = verifiedUser();
    $anotherUser = verifiedUser();

    $book = Book::factory()->for($owner)->create([
        'title' => 'Original Title',
    ]);

    $response = $this->actingAs($anotherUser)->put(route('books.update', $book), [
        'title' => 'Hijacked',
        'author' => $book->author,
        'description' => $book->description,
        'rating' => $book->rating,
    ]);

    $response->assertForbidden();

    expect($book->fresh()->title)->toBe('Original Title');
});

test('owner can delete a book', function () {
    $user = verifiedUser();

    $book = Book::factory()->for($user)->create();

    $response = $this->actingAs($user)->delete(route('books.destroy', $book));

    $response->assertRedirect(route('books.index'));

    $this->assertDatabaseMissing('books', [
        'id' => $book->id,
    ]);
});

test('landing page supports author date and rating filters', function () {
    $firstUser = User::factory()->create();
    $secondUser = User::factory()->create();

    Book::factory()->for($firstUser)->create([
        'author' => 'Alpha Author',
        'rating' => 4,
        'created_at' => now()->subDays(2),
    ]);

    Book::factory()->for($secondUser)->create([
        'author' => 'Beta Author',
        'rating' => 2,
        'created_at' => now(),
    ]);

    $response = $this->get(route('landing', [
        'author' => 'Beta',
        'uploaded_on' => now()->format('Y-m-d'),
        'rating' => 2,
    ]));

    $response->assertOk();
    $response->assertSee('Beta Author');
    $response->assertDontSee('Alpha Author');
});
