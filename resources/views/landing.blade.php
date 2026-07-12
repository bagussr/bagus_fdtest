<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Book Shelf') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-50 text-gray-900">
        <div class="min-h-screen">
            <header class="bg-white border-b border-gray-200">
                <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                    <h1 class="text-xl font-bold">Book Shelf</h1>
                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Login</a>
                            <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Register</a>
                        @endauth
                    </div>
                </div>
            </header>

            <main class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
                <section class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <h2 class="text-lg font-semibold mb-4">Browse Uploaded Books</h2>

                    <form method="GET" action="{{ route('landing') }}" class="grid gap-4 md:grid-cols-4">
                        <div>
                            <label for="author" class="block text-sm font-medium text-gray-700">Author</label>
                            <input id="author" name="author" type="text" value="{{ $filters['author'] ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Search author">
                        </div>
                        <div>
                            <label for="uploaded_on" class="block text-sm font-medium text-gray-700">Date Uploaded</label>
                            <input id="uploaded_on" name="uploaded_on" type="date" value="{{ $filters['uploaded_on'] ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="rating" class="block text-sm font-medium text-gray-700">Rating</label>
                            <select id="rating" name="rating" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All ratings</option>
                                @for ($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" @selected((string) ($filters['rating'] ?? '') === (string) $i)>{{ $i }} stars</option>
                                @endfor
                            </select>
                        </div>
                        <div class="flex items-end gap-2">
                            <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Filter</button>
                            <a href="{{ route('landing') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Reset</a>
                        </div>
                    </form>
                </section>

                @if ($books->count() === 0)
                    <div class="rounded-lg border border-dashed border-gray-300 bg-white p-10 text-center text-gray-500">
                        No books found for the selected filters.
                    </div>
                @else
                    <section class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($books as $book)
                            <article class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                                <div class="h-52 bg-gray-100 flex items-center justify-center overflow-hidden">
                                    @if ($book->cover_path)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($book->cover_path) }}" alt="{{ $book->title }} cover" class="h-full w-full object-cover">
                                    @else
                                        <span class="text-sm text-gray-400">No Cover</span>
                                    @endif
                                </div>
                                <div class="p-4 space-y-2">
                                    <h3 class="font-semibold text-lg leading-tight">{{ $book->title }}</h3>
                                    <p class="text-sm text-gray-600">By {{ $book->author }}</p>
                                    <p class="text-sm text-gray-600">Uploaded by {{ $book->user->name }}</p>
                                    <p class="text-sm text-gray-600">Rating: {{ $book->rating }}/5</p>
                                    <p class="text-sm text-gray-500">Uploaded: {{ $book->created_at->format('Y-m-d') }}</p>
                                </div>
                            </article>
                        @endforeach
                    </section>

                    <div class="mt-6">
                        {{ $books->links() }}
                    </div>
                @endif
            </main>
        </div>
    </body>
</html>
