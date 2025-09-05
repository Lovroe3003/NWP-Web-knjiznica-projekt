<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;

class CatalogController extends Controller
{
    public function index()
    {
        $books = Book::with(['author','category'])
            ->orderBy('title')
            ->paginate(10);

        return view('member.catalog.index', compact('books'));
    }
}
