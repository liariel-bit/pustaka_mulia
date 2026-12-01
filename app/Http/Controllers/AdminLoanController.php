<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class AdminLoanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->status;

        $loans = Loan::with(['user', 'book'])
            ->when($request->q, fn ($query, $s) => $query->where(function ($w) use ($s) {
                $w->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%"))
                  ->orWhereHas('book', fn ($b) => $b->where('title', 'like', "%{$s}%"));
            }))
            ->when($status === 'dipinjam', fn ($q) => $q->where('status', 'dipinjam'))
            ->when($status === 'dikembalikan', fn ($q) => $q->where('status', 'dikembalikan'))
            ->when($status === 'terlambat', fn ($q) => $q->where('status', 'dipinjam')->whereDate('due_date', '<', today()))
            ->latest('loan_date')->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.loans', compact('loans', 'status'));
    }
}
