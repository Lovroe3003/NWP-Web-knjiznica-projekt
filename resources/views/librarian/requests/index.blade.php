<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Zahtjevi za posudbu</h2>
    </x-slot>

    <div class="p-6 space-y-4 w-3/4 mx-auto">
        @if (session('status'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
        @endif

        <div class="overflow-x-auto rounded border">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-2">Korisnik</th>
                        <th class="text-left px-4 py-2">Knjiga</th>
                        <th class="text-left px-4 py-2">Zahtijevano</th>
                        <th class="text-right px-4 py-2">Akcije</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($requests as $req)
                        <tr>
                            <td class="px-4 py-2">{{ $req->user->name }} <span class="text-xs text-gray-500">({{ $req->user->email }})</span></td>
                            <td class="px-4 py-2">{{ $req->book->title }}</td>
                            <td class="px-4 py-2">{{ \Illuminate\Support\Carbon::parse($req->requested_at)->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-2">
                                <div class="flex justify-end gap-2">
                                    <form method="POST" action="{{ route('librarian.requests.approve', $req) }}"
                                          onsubmit="return confirm('Odobriti zahtjev?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-3 py-1 bg-emerald-600 text-white rounded hover:bg-emerald-700">
                                            Odobri
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('librarian.requests.decline', $req) }}"
                                          onsubmit="return confirm('Odbiti zahtjev?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                            Odbij
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-center text-gray-500" colspan="4">Nema zahtjeva.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $requests->links() }}
        </div>
    </div>
</x-app-layout>
