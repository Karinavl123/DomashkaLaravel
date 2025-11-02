<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900 leading-tight">
            {{ __('Бібліотечний Каталог') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($books as $book)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition duration-300 hover:scale-105 hover:shadow-2xl">
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">
                                <a href="{{ route('books.show', $book) }}" class="hover:text-blue-600">
                                    {{ $book->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-gray-600">
                                <span class="font-semibold">Автор:</span>
                                <a href="{{ route('authors.show', $book->author) }}" class="text-blue-500 hover:text-blue-700 hover:underline">
                                    {{ $book->author->name }}
                                </a>
                            </p>
                            <p class="text-gray-700 mt-4 line-clamp-3">{{ Str::limit($book->description, 100) }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-lg shadow-lg p-6 text-center text-gray-700">
                        <p>Наразі книг у бібліотеці немає.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8 flex justify-center">
                {{ $books->links() }}
            </div>

        </div>
    </div>
</x-app-layout>