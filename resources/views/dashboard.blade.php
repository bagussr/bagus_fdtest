<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Home') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-3">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg md:col-span-2">
                    <div class="p-6 text-gray-900 space-y-4">
                        <h3 class="text-lg font-semibold">User Details</h3>
                        <dl class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm text-gray-500">Name</dt>
                                <dd class="font-medium">{{ $user->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-500">Email</dt>
                                <dd class="font-medium">{{ $user->email }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 space-y-4">
                        <h3 class="text-lg font-semibold">Overview</h3>
                        <div>
                            <p class="text-sm text-gray-500">Books Uploaded</p>
                            <p class="text-3xl font-bold">{{ $bookCount }}</p>
                        </div>

                        <div class="space-y-2">
                            <a href="{{ route('books.index') }}" class="block rounded-md bg-indigo-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-indigo-700">Manage Books</a>
                            <a href="{{ route('users.index') }}" class="block rounded-md border border-gray-300 px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">Browse Users</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
