<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Web knjižnica</h2>
    </x-slot>

    <div class="p-6 space-y-6 w-3/4 mx-auto">
        <div class="rounded border p-4">
            <h3 class="font-semibold mb-3">Katalog i posudbe</h3>
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('member.catalog.index') }}"
                    class="px-4 py-2 bg-slate-600 text-white rounded hover:bg-slate-700">
                        Katalog knjiga
                </a>
                <a href="{{ route('member.requests.index') }}"
                    class="px-4 py-2 bg-slate-600 text-white rounded hover:bg-slate-700">
                        Moji zahtjevi
                </a>
                <a href="{{ route('member.loans.index') }}"
                    class="px-4 py-2 bg-slate-600 text-white rounded hover:bg-slate-700">
                        Moje posudbe
                </a>
            </div>
        </div>
    </div>
</x-app-layout>