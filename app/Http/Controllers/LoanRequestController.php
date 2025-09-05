<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\LoanRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanRequestController extends Controller
{
    public function index()
    {
        $requests = LoanRequest::with(['user','book'])
            ->where('status', 'pending')
            ->orderBy('requested_at')
            ->paginate(10);

        return view('librarian.requests.index', compact('requests'));
    }

    public function approve(LoanRequest $loanRequest)
    {
        if ($loanRequest->status !== 'pending') {
            return back()->with('status', 'Zahtjev je već obrađen.');
        }

        $book = Book::lockForUpdate()->find($loanRequest->book_id);

        if (!$book || $book->available_copies < 1) {
            // provjerava ako je u međuvremenu nestalo kopija knjige
            $loanRequest->update([
                'status' => 'declined',
                'processed_at' => now(),
            ]);
            return back()->with('status', 'Nema dostupnih primjeraka; zahtjev je odbijen.');
        }

        DB::transaction(function () use ($loanRequest, $book) {
            Loan::create([
                'user_id' => $loanRequest->user_id,
                'book_id' => $loanRequest->book_id,
                'borrowed_at' => now(),
                'due_at' => now()->addDays(14),
                'status' => 'borrowed',
            ]);

            $book->decrement('available_copies');

            $loanRequest->update([
                'status' => 'approved',
                'processed_at' => now(),
            ]);
        });

        return back()->with('status', 'Zahtjev je odobren i posudba evidentirana.');
    }

    public function decline(LoanRequest $loanRequest)
    {
        if ($loanRequest->status !== 'pending') {
            return back()->with('status', 'Zahtjev je već obrađen.');
        }

        $loanRequest->update([
            'status' => 'declined',
            'processed_at' => now(),
        ]);

        return back()->with('status', 'Zahtjev je odbijen.');
    }
}
