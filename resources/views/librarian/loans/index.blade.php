<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Posudbe</h2>
    </x-slot>

    <div class="p-6 space-y-4 w-3/4 mx-auto">
        @if (session('status'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
        @endif

        <div class="flex justify-between items-center">
            <div>Popis posudbi</div>
            <a href="{{ route('librarian.loans.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
               Nova posudba
            </a>
        </div>

        <div class="overflow-x-auto rounded border">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-2">Korisnik</th>
                        <th class="text-left px-4 py-2">Knjiga</th>
                        <th class="text-left px-4 py-2">Posuđeno</th>
                        <th class="text-left px-4 py-2">Rok povrata</th>
                        <th class="text-left px-4 py-2">Vraćeno</th>
                        <th class="text-right px-4 py-2">Akcije</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($loans as $loan)
                        <tr>
                            <td class="px-4 py-2">{{ $loan->user->name }} <span class="text-gray-500 text-xs">({{ $loan->user->email }})</span></td>
                            <td class="px-4 py-2">{{ $loan->book->title }}</td>
                            <td class="px-4 py-2">{{ \Illuminate\Support\Carbon::parse($loan->borrowed_at)->format('d-M-Y') }}</td>
                            <td class="px-4 py-2">{{ \Illuminate\Support\Carbon::parse($loan->due_at)->format('d-M-Y') }}</td>
                            <td class="px-4 py-2">
                                {{ $loan->returned_at ? \Illuminate\Support\Carbon::parse($loan->returned_at)->format('d-M-Y') : '—' }}
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex justify-end">
                                    @if (is_null($loan->returned_at))
                                        <form method="POST" action="{{ route('librarian.loans.return', $loan) }}"
                                              onsubmit="return confirm('Označiti posudbu kao vraćenu?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1 bg-emerald-600 text-white rounded hover:bg-emerald-700">
                                                Označi vraćeno
                                            </button>
                                        </form>
                                    @else
                                        <span class="px-3 py-1 rounded bg-gray-200 text-gray-700">Vraćeno</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-center text-gray-500" colspan="6">Nema posudbi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $loans->links() }}
        </div>
    </div>
</x-app-layout>
