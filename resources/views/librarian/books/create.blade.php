<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Dodaj knjigu</h2>
    </x-slot>

    <div class="p-6 max-w-2xl space-y-6 w-3/4 mx-auto">
        @if (session('status'))
            <div class="p-3 rounded bg-green-100 text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('librarian.books.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium">Naslov</label>
                <input type="text" name="title" value="{{ old('title') }}"
                       class="mt-1 block w-full rounded border-gray-300" required />
                @error('title')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Autor</label>
                @if ($authors->count())
                    <select name="author_id" class="mt-1 block w-full rounded border-gray-300" required>
                        @foreach ($authors as $author)
                            <option value="{{ $author->id }}" @selected(old('author_id') == $author->id)>{{ $author->name }}</option>
                        @endforeach
                    </select>
                @else
                    <p class="text-sm text-gray-600">Najprije treba unijeti barem jednog autora.</p>
                @endif
                @error('author_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Kategorija</label>
                @if ($categories->count())
                    <select name="category_id" class="mt-1 block w-full rounded border-gray-300" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                @else
                    <p class="text-sm text-gray-600">Najprije treba unijeti barem jednu kategoriju.</p>
                @endif
                @error('category_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">ISBN (opcionalno)</label>
                <input type="text" name="isbn" value="{{ old('isbn') }}"
                       class="mt-1 block w-full rounded border-gray-300" />
                @error('isbn')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Ukupan broj primjeraka</label>
                <input type="number" name="total_copies" min="1" value="{{ old('total_copies', 1) }}"
                       class="mt-1 block w-full rounded border-gray-300" required />
                @error('total_copies')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    Spremi knjigu
                </button>
                <a href="{{ route('librarian.books.index') }}"
                   class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                    Odustani
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
