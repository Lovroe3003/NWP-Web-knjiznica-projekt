<?php

namespace App\Http\Controllers;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::orderBy('name')->paginate(10);
        return view('librarian.authors.index', compact('authors'));
    }

    public function create()
    {
        return view('librarian.authors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:authors,name'],
        ]);

        Author::create(['name' => $validated['name']]);

        return redirect()
            ->route('librarian.authors.index')
            ->with('status', 'Autor je dodan.');
    }

    public function delete(Author $author)
    {
        $author->delete();

        return redirect()
            ->route('librarian.authors.index')
            ->with('status', 'Autor je obrisan.');
    }
}
