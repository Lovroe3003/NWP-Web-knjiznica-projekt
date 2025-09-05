<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Kategorije</h2>
    </x-slot>

    <div class="p-6 space-y-4 w-3/4 mx-auto">
        @if (session('status'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
        @endif

        <div class="flex justify-between items-center">
            <div>Popis kategorija</div>
            <a href="{{ route('librarian.categories.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
               Dodaj kategoriju
            </a>
        </div>

        <div class="overflow-x-auto rounded border">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-2">Naziv</th>
                        <th class="text-right px-4 py-2">Akcije</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="px-4 py-2">{{ $category->name }}</td>
                            <td class="px-4 py-2">
                                <div class="flex justify-end">
                                    <form method="POST" action="{{ route('librarian.categories.delete', $category) }}"
                                          onsubmit="return confirm('Obrisati kategoriju?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                            Obriši
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-center text-gray-500" colspan="2">Nema kategorija.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $categories->links() }}
        </div>
    </div>
</x-app-layout>
