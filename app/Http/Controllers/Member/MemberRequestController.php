<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\LoanRequest;
use Illuminate\Http\Request;

class MemberRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = LoanRequest::with(['book'])
            ->where('user_id', $request->user()->id)
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('requested_at')
            ->paginate(10);

        return view('member.requests.index', compact('requests'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
        ]);

        $user = $request->user();
        $book = Book::findOrFail($validated['book_id']);


        if ($book->available_copies < 1) {
            return back()->withErrors(['book_id' => 'Knjiga trenutno nije dostupna za posudbu.'])->withInput();
        }

        $exists = LoanRequest::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return back()->withErrors(['book_id' => 'Već postoji aktivan zahtjev za ovu knjigu.'])->withInput();
        }

        LoanRequest::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status'  => 'pending',
            'requested_at' => now(),
        ]);

        return back()->with('status', 'Zahtjev za posudbu je poslan i čeka odobrenje.');
    }

}
