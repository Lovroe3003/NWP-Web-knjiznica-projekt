<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LoanController extends Controller
{
    
    public function index()
    {
        $loans = Loan::with(['book', 'user'])
            ->orderByRaw("CASE WHEN returned_at IS NULL THEN 0 ELSE 1 END") // aktivne prije vraćenih
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('librarian.loans.index', compact('loans'));
    }

    //nova posudba ali knjiznicar je pravi za clana
    public function create()
    {
        $members = User::where('role', 'member')->orderBy('name')->get(['id', 'name', 'email']);
        $books = Book::where('available_copies', '>', 0)->orderBy('title')->get(['id', 'title', 'available_copies']);

        return view('librarian.loans.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'book_id' => ['required', 'exists:books,id'],
            'borrowed_at' => ['required', 'date'],
            'due_at' => ['required', 'date', 'after_or_equal:borrowed_at'],
        ]);


        $member = User::findOrFail($validated['user_id']);
        if ($member->role !== 'member') {
            return back()->withErrors(['user_id' => 'Posudba je dopuštena samo korisnicima s ulogom member.'])->withInput();
        }

        $book = Book::findOrFail($validated['book_id']);
        if ($book->available_copies < 1) {
            return back()->withErrors(['book_id' => 'Nema dostupnih primjeraka za posudbu.'])->withInput();
        }

        $already = Loan::where('user_id', $member->id)
            ->where('book_id', $book->id)
            ->whereNull('returned_at')
            ->exists();

        if ($already) {
            return back()->withErrors(['book_id' => 'Korisnik već ima aktivnu posudbu za ovu knjigu.'])->withInput();
        }


        DB::transaction(function () use ($validated, $book) {
            Loan::create([
                'user_id' => $validated['user_id'],
                'book_id' => $validated['book_id'],
                'borrowed_at' => $validated['borrowed_at'],
                'due_at' => $validated['due_at'],
                'status' => 'borrowed',
            ]);

            $book->decrement('available_copies');
        });

        return redirect()->route('librarian.loans.index')->with('status', 'Posudba je evidentirana.');
    }

    public function return(Loan $loan)
    {
        if ($loan->returned_at !== null) {
            return redirect()->route('librarian.loans.index')->with('status', 'Posudba je već označena kao vraćena.');
        }

        DB::transaction(function () use ($loan) {
            $loan->update([
                'returned_at' => now(),
                'status' => 'returned',
            ]);

            $loan->book()->update([
                'available_copies' => DB::raw('available_copies + 1'),
            ]);
        });

        return redirect()->route('librarian.loans.index')->with('status', 'Povrat knjige je evidentiran.');
    }
}