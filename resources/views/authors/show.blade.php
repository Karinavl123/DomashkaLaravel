<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900 leading-tight">
            {{ $author->name }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden p-8">
                
                <h1 class="text-3xl font-extrabold text-gray-900 mb-4">{{ $author->name }}</h1>
                
                <div class="mt-4 mb-8">
                    <h3 class="font-bold text-xl text-gray-800 mb-3">Біографія:</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $author->bio }}</p>
                </div>

                <hr class="my-6 border-gray-300">

                <h2 class="text-2xl font-bold text-gray-900 mb-5">Книги цього автора:</h2>
                <div class="space-y-4">
                    @forelse ($author->books as $book)
                        <div class="bg-gray-50 p-4 rounded-md shadow-sm border border-gray-200 hover:bg-gray-100 transition duration-150 ease-in-out">
                            <h4 class="text-lg font-semibold text-gray-800">
                                <a href="{{ route('books.show', $book) }}" class="hover:text-blue-600">
                                    {{ $book->title }}
                                </a>
                            </h4>
                            <p class="text-sm text-gray-600 mt-1">{{ Str::limit($book->description, 70) }}</p>
                        </div>
                    @empty
                        <p class="text-gray-600">У цього автора ще немає доданих книг.</p>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>