<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Administrator panel</h2>
    </x-slot>

    <div class="p-6 space-y-6 w-3/4 mx-auto">
        @if (session('status'))
            <div class="p-3 rounded bg-green-100 text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="rounded border p-4">
            <h3 class="font-semibold mb-3">Upravljanje korisnicima</h3>
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('admin.users.index') }}"
                class="px-4 py-2 bg-slate-600 text-white rounded hover:bg-slate-700">
                    Popis korisnika
                </a>
                <a href="{{ route('admin.users.create') }}"
                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    Dodaj novog korisnika
                </a>
            </div>
        </div>
        <div class="rounded border p-4">
            <h3 class="font-semibold mb-3">Upravljanje knjigama</h3>
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('librarian.books.index') }}"
                class="px-4 py-2 bg-slate-600 text-white rounded hover:bg-slate-700">
                    Popis knjiga
                </a>
                <a href="{{ route('librarian.books.create') }}"
                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    Dodaj knjigu
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
