<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Korisnici</h2>
    </x-slot>

    <div class="p-6 space-y-4 w-3/4 mx-auto">
        @if (session('status'))
            <div class="p-3 rounded bg-green-100 text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex justify-between items-center">
            <div>Popis registriranih korisnika: </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.users.create') }}"
                    class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        Dodaj korisnika
                </a>
                <a href="{{ route('admin.users.export.members.xlsx') }}"
                    class="px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700">
                        Izvezi članove (XLSX)
                </a>
            </div>


        </div>

        <div class="overflow-x-auto rounded border">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-2">Ime</th>
                        <th class="text-left px-4 py-2">Email</th>
                        <th class="text-left px-4 py-2">Uloga</th>
                        <th class="text-right px-4 py-2">Akcije</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-4 py-2">{{ $user->name }}</td>
                            <td class="px-4 py-2">{{ $user->email }}</td>
                            <td class="px-4 py-2 capitalize">{{ $user->role }}</td>
                            <td class="px-4 py-2">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="px-3 py-1 bg-amber-500 text-white rounded hover:bg-amber-600">
                                        Uredi
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.delete', $user) }}"
                                          onsubmit="return confirm('Sigurno obrisati korisnika?');">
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
                            <td class="px-4 py-4 text-center text-gray-500" colspan="4">Nema korisnika.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
