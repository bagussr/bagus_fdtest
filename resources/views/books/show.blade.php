<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('View Book') }}
            </h2>
            <a href="{{ route('books.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 grid gap-6 md:grid-cols-3">
                    <div class="md:col-span-1">
                        <div class="rounded-lg border border-gray-200 bg-gray-50 overflow-hidden h-80 flex items-center justify-center">
                            @if ($book->cover_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($book->cover_path) }}" alt="{{ $book->title }} cover" class="h-full w-full object-cover">
                            @else
                                <span class="text-sm text-gray-400">No Cover</span>
                            @endif
                        </div>
                    </div>
                    <div class="md:col-span-2 space-y-4">
                        <h3 class="text-2xl font-bold">{{ $book->title }}</h3>
                        <p class="text-gray-600">Author: {{ $book->author }}</p>
                        <p class="text-gray-600">Rating: {{ $book->rating }}/5</p>
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $book->description ?: 'No description.' }}</p>

                        <div class="flex items-center gap-3">
                            <a href="{{ route('books.edit', $book) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Edit</a>
                            <form method="POST" action="{{ route('books.destroy', $book) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700" onclick="return confirm('Delete this book?')">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
