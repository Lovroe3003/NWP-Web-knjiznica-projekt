<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $loans = Loan::with(['book'])
            ->where('user_id', $request->user()->id)
            ->orderByRaw("CASE WHEN returned_at IS NULL THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('member.loans.index', compact('loans'));
    }
}
