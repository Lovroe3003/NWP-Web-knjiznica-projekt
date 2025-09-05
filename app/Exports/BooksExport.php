<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BooksExport implements FromQuery, WithHeadings, WithMapping
{
    public function query()
    {
        return Book::query()->with(['author','category'])->orderBy('title');
    }

    public function headings(): array
    {
        return ['Naslov', 'Autor', 'Kategorija', 'ISBN', 'Dostupno', 'Ukupno'];
    }

    public function map($book): array
    {
        return [
            $book->title,
            optional($book->author)->name,
            optional($book->category)->name,
            $book->isbn,
            $book->available_copies,
            $book->total_copies,
        ];
    }
}
