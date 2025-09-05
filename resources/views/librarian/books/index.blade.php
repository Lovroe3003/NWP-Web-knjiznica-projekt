<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Knjige</h2>
    </x-slot>

    <div class="p-6 space-y-4 w-3/4 mx-auto">
        @if (session('status'))
            <div class="p-3 rounded bg-green-100 text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex justify-between items-center">
            <div>Popis knjiga</div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('librarian.books.create') }}"
                    class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    Dodaj knjigu
                </a>
                <a href="{{ route('librarian.books.export.xlsx') }}"
                    class="px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700">
                    Izvezi popis knjiga (XLSX)
                </a>
            </div>
            

        </div>

        <div class="overflow-x-auto rounded border">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-2">Naslov</th>
                        <th class="text-left px-4 py-2">Autor</th>
                        <th class="text-left px-4 py-2">Kategorija</th>
                        <th class="text-left px-4 py-2">ISBN</th>
                        <th class="text-right px-4 py-2">Dostupno</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($books as $book)
                        <tr>
                            <td class="px-4 py-2">{{ $book->title }}</td>
                            <td class="px-4 py-2">{{ $book->author->name ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $book->category->name ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $book->isbn ?? '—' }}</td>
                            <td class="px-4 py-2 text-right">{{ $book->available_copies }} / {{ $book->total_copies }}</td>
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
    </div>
</x-app-layout>
