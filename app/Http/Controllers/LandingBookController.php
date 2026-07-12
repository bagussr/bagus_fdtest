<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingBookController extends Controller
{
    /**
     * Display public landing page with uploaded books.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'author' => ['nullable', 'string', 'max:255'],
            'uploaded_on' => ['nullable', 'date'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
        ]);

        $author = $validated['author'] ?? null;
        $uploadedOn = $validated['uploaded_on'] ?? null;
        $rating = $validated['rating'] ?? null;

        $books = Book::query()
            ->with('user:id,name')
            ->when($author, fn ($query, string $value) => $query->where('author', 'like', "%{$value}%"))
            ->when($uploadedOn, fn ($query, string $value) => $query->whereDate('created_at', $value))
            ->when($rating, fn ($query, int $value) => $query->where('rating', $value))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('landing', [
            'books' => $books,
            'filters' => [
                'author' => $author,
                'uploaded_on' => $uploadedOn,
                'rating' => $rating,
            ],
        ]);
    }
}
