<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Moje posudbe</h2>
    </x-slot>

    <div class="p-6 space-y-4 w-3/4 mx-auto">
        <div class="overflow-x-auto rounded border">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-2">Knjiga</th>
                        <th class="text-left px-4 py-2">Posuđeno</th>
                        <th class="text-left px-4 py-2">Rok povrata</th>
                        <th class="text-left px-4 py-2">Vraćeno</th>
                        <th class="text-left px-4 py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($loans as $loan)
                        <tr>
                            <td class="px-4 py-2">{{ $loan->book->title }}</td>
                            <td class="px-4 py-2">{{ \Illuminate\Support\Carbon::parse($loan->borrowed_at)->format('d-M-Y') }}</td>
                            <td class="px-4 py-2">{{ \Illuminate\Support\Carbon::parse($loan->due_at)->format('d-M-Y') }}</td>
                            <td class="px-4 py-2">
                                {{ $loan->returned_at ? \Illuminate\Support\Carbon::parse($loan->returned_at)->format('d-M-Y') : '—' }}
                            </td>
                            <td class="px-4 py-2">{{ __('status.'.$loan->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-center text-gray-500" colspan="5">Nema posudbi.</td>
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
