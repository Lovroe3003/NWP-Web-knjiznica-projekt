<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Moji zahtjevi</h2>
    </x-slot>

    <div class="p-6 space-y-4 w-3/4 mx-auto">
        @if (session('status'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
        @endif

        <div class="overflow-x-auto rounded border">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-2">Knjiga</th>
                        <th class="text-left px-4 py-2">Status</th>
                        <th class="text-left px-4 py-2">Zahtijevano</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($requests as $req)
                        <tr>
                            <td class="px-4 py-2">{{ $req->book->title }}</td>
                            <td class="px-4 py-2 capitalize">
                                {{ __('status.'.$req->status) }}
                            </td>
                            <td class="px-4 py-2">
                                {{ \Illuminate\Support\Carbon::parse($req->requested_at)->format('d-M-Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-center text-gray-500" colspan="3">Nema zahtjeva.</td>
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
