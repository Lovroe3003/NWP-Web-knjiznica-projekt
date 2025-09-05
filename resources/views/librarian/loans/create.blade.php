<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Nova posudba</h2>
    </x-slot>

    <div class="p-6 max-w-2xl space-y-6 w-3/4 mx-auto">
        <form method="POST" action="{{ route('librarian.loans.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium">Član</label>
                @if ($members->count())
                    <select name="user_id" class="mt-1 block w-full rounded border-gray-300" required>
                        @foreach ($members as $m)
                            <option value="{{ $m->id }}" @selected(old('user_id') == $m->id)>{{ $m->name }} ({{ $m->email }})</option>
                        @endforeach
                    </select>
                @else
                    <p class="text-sm text-gray-600">Nema članova (member). Dodaj korisnika u admin panelu.</p>
                @endif
                @error('user_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Knjiga</label>
                @if ($books->count())
                    <select name="book_id" class="mt-1 block w-full rounded border-gray-300" required>
                        @foreach ($books as $b)
                            <option value="{{ $b->id }}" @selected(old('book_id') == $b->id)>{{ $b->title }} — dostupno: {{ $b->available_copies }}</option>
                        @endforeach
                    </select>
                @else
                    <p class="text-sm text-gray-600">Nema dostupnih knjiga (available_copies > 0).</p>
                @endif
                @error('book_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Datum posudbe</label>
                <input type="date" name="borrowed_at" value="{{ old('borrowed_at', now()->format('Y-m-d')) }}"
                       class="mt-1 block w-full rounded border-gray-300" required />
                @error('borrowed_at') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Rok povrata</label>
                <input type="date" name="due_at" value="{{ old('due_at', now()->addDays(14)->format('Y-m-d')) }}"
                       class="mt-1 block w-full rounded border-gray-300" required />
                @error('due_at') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    Spremi posudbu
                </button>
                <a href="{{ route('librarian.loans.index') }}"
                   class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                    Odustani
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
