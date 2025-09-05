<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with(['author', 'category'])
            ->orderBy('title')
            ->paginate(10);

        return view('librarian.books.index', compact('books'));
    }

    public function create()
    {
        $authors = Author::orderBy('name')->get(['id', 'name']);
        $categories = Category::orderBy('name')->get(['id', 'name']);

        return view('librarian.books.create', compact('authors', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author_id' => ['required', 'exists:authors,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'isbn' => ['nullable', 'string', 'max:32', 'unique:books,isbn'],
            'total_copies' => ['required', 'integer', 'min:1'],
        ]);

        $book = Book::create([
            'title' => $validated['title'],
            'author_id' => $validated['author_id'],
            'category_id' => $validated['category_id'],
            'isbn' => $validated['isbn'] ?? null,
            'total_copies' => $validated['total_copies'],
            'available_copies' => $validated['total_copies'],
        ]);

        return redirect()
            ->route('librarian.books.index')
            ->with('status', "Knjiga “{$book->title}” je dodana.");
    }
}
