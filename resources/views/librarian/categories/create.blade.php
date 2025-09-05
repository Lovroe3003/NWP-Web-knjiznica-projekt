<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Dodaj kategoriju</h2>
    </x-slot>

    <div class="p-6 max-w-xl space-y-6 w-3/4 mx-auto">
        <form method="POST" action="{{ route('librarian.categories.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium">Naziv</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="mt-1 block w-full rounded border-gray-300" required />
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    Spremi
                </button>
                <a href="{{ route('librarian.categories.index') }}"
                   class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                    Odustani
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
