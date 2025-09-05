<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Panel za knjižničara</h2>
    </x-slot>

    <div class="p-6 space-y-6 w-3/4 mx-auto">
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

        <div class="rounded border p-4 mt-6">
            <h3 class="font-semibold mb-3">Autori i kategorije</h3>
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('librarian.authors.index') }}"
                class="px-4 py-2 bg-slate-600 text-white rounded hover:bg-slate-700">
                Popis autora
                </a>
                <a href="{{ route('librarian.authors.create') }}"
                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Dodaj autora
                </a>

                <a href="{{ route('librarian.categories.index') }}"
                class="px-4 py-2 bg-slate-600 text-white rounded hover:bg-slate-700">
                Popis kategorija
                </a>
                <a href="{{ route('librarian.categories.create') }}"
                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Dodaj kategoriju
                </a>
            </div>
        </div>

        <div class="rounded border p-4 mt-6">
            <h3 class="font-semibold mb-3">Posudbe</h3>
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('librarian.loans.index') }}"
                class="px-4 py-2 bg-slate-600 text-white rounded hover:bg-slate-700">
                Popis posudbi
                </a>
                <a href="{{ route('librarian.loans.create') }}"
                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Nova posudba
                </a>
            </div>
        </div>

        <div class="rounded border p-4 mt-6">
            <h3 class="font-semibold mb-3">Zahtjevi za posudbu</h3>
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('librarian.requests.index') }}"
                class="px-4 py-2 bg-slate-600 text-white rounded hover:bg-slate-700">
                Pregled zahtjeva
                </a>
            </div>
        </div>

    </div>

</x-app-layout>
