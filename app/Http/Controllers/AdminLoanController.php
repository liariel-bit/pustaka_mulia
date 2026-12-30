<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminLoanController extends Controller
{
    public function ktm(Loan $loan)
    {
        abort_unless($loan->ktm_photo && Storage::disk('local')->exists($loan->ktm_photo), 404);

        return Storage::disk('local')->response($loan->ktm_photo);
    }

    public function index(Request $request)
    {
        $status = $request->status;

        $loans = Loan::with(['user', 'book'])
            ->when($request->q, fn ($query, $s) => $query->where(function ($w) use ($s) {
                $w->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%"))
                  ->orWhere('nim', 'like', "%{$s}%")
                  ->orWhereHas('book', fn ($b) => $b->where('title', 'like', "%{$s}%"));
            }))
            ->when($status === 'pengajuan', fn ($q) => $q->where('status', 'diajukan'))
            ->when($status === 'siap', fn ($q) => $q->where('status', 'siap_diambil'))
            ->when($status === 'hilang-rusak', fn ($q) => $q->whereIn('status', ['hilang', 'rusak']))
            ->when($status === 'pengembalian', fn ($q) => $q->where('status', 'dipinjam')
                ->whereNull('return_date')
                ->whereNotNull('return_requested_at'))
            ->when($status === 'dipinjam', fn ($q) => $q->where('status', 'dipinjam'))
            ->when($status === 'terlambat', fn ($q) => $q->terlambat())
            ->when($status === 'denda', fn ($q) => $q->dendaBelumLunas())
            ->when($status === 'dikembalikan', fn ($q) => $q->where('status', 'dikembalikan'))
            ->when($status === 'ditolak', fn ($q) => $q->where('status', 'ditolak'))
            ->when($status === 'dibatalkan', fn ($q) => $q->where('status', 'dibatalkan'))
            ->latest('loan_date')->latest('id')
            ->paginate(10)
            ->withQueryString();

        $pengajuan = Loan::where('status', 'diajukan')->count();
        $menunggu = Loan::where('status', 'dipinjam')
            ->whereNull('return_date')
            ->whereNotNull('return_requested_at')
            ->count();

        $siap = Loan::where('status', 'siap_diambil')->count();
        $denda = Loan::dendaBelumLunas()->count();

        return view('admin.loans', compact('loans', 'status', 'pengajuan', 'menunggu', 'siap', 'denda'));
    }
}
