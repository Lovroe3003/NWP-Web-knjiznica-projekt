<?php

namespace App\Http\Controllers\Exports;

use App\Http\Controllers\Controller;
use App\Exports\BooksExport;
use Maatwebsite\Excel\Facades\Excel;

class BookExportController extends Controller
{
    public function xlsx()
    {
        $fileName = 'books_' . now()->format('dmY_His') . '.xlsx';
        return Excel::download(new BooksExport, $fileName);
    }
}
