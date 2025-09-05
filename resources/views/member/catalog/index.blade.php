<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Katalog</h2>
    </x-slot>

    <div class="p-6 space-y-4 w-3/4 mx-auto">
        @if (session('status'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
        @endif

        <div class="overflow-x-auto rounded border">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-2">Naslov</th>
                        <th class="text-left px-4 py-2">Autor</th>
                        <th class="text-left px-4 py-2">Kategorija</th>
                        <th class="text-right px-4 py-2">Dostupno</th>
                        <th class="text-right px-4 py-2">Akcija</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($books as $book)
                        <tr>
                            <td class="px-4 py-2">{{ $book->title }}</td>
                            <td class="px-4 py-2">{{ $book->author->name ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $book->category->name ?? '—' }}</td>
                            <td class="px-4 py-2 text-right">
                                {{ $book->available_copies }} / {{ $book->total_copies }}
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex justify-end">
                                    @if ($book->available_copies > 0)
                                        <form method="POST" action="{{ route('member.requests.store') }}">
                                            @csrf
                                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                                            <button type="submit"
                                                class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                                Zatraži posudbu
                                            </button>
                                        </form>
                                    @else
                                        <button type="button"
                                            class="px-3 py-1 bg-gray-300 text-gray-700 rounded cursor-not-allowed"
                                            title="Knjiga trenutno nije dostupna">
                                            Nije dostupno
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-center text-gray-500" colspan="5">Nema zapisa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $books->links() }}
        </div>

        @error('book_id')
            <div class="p-3 rounded bg-red-100 text-red-800">{{ $message }}</div>
        @enderror
    </div>
</x-app-layout>
