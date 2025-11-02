<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900 leading-tight">
            {{ $book->title }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden p-8">
                
                <h1 class="text-3xl font-extrabold text-gray-900 mb-4">{{ $book->title }}</h1>

                <p class="text-lg text-gray-700 mb-6">
                    <span class="font-semibold">Автор:</span> 
                    <a href="{{ route('authors.show', $book->author) }}" class="text-blue-600 hover:text-blue-800 hover:underline">
                        {{ $book->author->name }}
                    </a>
                </p>

                <div class="mt-6 border-t pt-6">
                    <h3 class="font-bold text-xl text-gray-800 mb-3">Опис книги:</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $book->description }}</p>
                </div>

                <div class="mt-8 text-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Повернутися до каталогу
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>