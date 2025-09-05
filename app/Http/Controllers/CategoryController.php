<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->paginate(10);
        return view('librarian.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('librarian.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ]);

        Category::create(['name' => $validated['name']]);

        return redirect()
            ->route('librarian.categories.index')
            ->with('status', 'Kategorija je dodana.');
    }

    public function delete(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('librarian.categories.index')
            ->with('status', 'Kategorija je obrisana.');
    }
}