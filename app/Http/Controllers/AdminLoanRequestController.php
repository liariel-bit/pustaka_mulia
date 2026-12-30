<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Notifications\Pemberitahuan;
use App\Services\AntreanBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminLoanRequestController extends Controller
{
    public function approve(Loan $loan)
    {
        if ($loan->user_id === auth()->id()) {
            return back()->with('error', 'Kamu tidak bisa menyetujui pinjamanmu sendiri.');
        }

        $hasil = DB::transaction(function () use ($loan) {
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($loan->status !== 'diajukan') {
                return 'sudah';
            }

            $book = Book::lockForUpdate()->findOrFail($loan->book_id);

            if ($book->stock < 1) {
                return 'habis';
            }

            // stok ditahan; masa pinjam baru dihitung saat buku diambil
            $loan->update([
                'status' => 'siap_diambil',
                'pickup_deadline' => today()->addDays(config('perpustakaan.batas_ambil')),
            ]);

            $book->decrement('stock');

            return 'ok';
        });

        if ($hasil === 'ok') {
            $loan->refresh();
            $loan->user->notify(new Pemberitahuan(
                'Peminjaman disetujui',
                "{$loan->book->title} siap diambil di perpustakaan paling lambat {$loan->pickup_deadline->translatedFormat('d M Y')}. Bawa KTM-mu.",
                route('dashboard', [], false),
            ));
        }

        return match ($hasil) {
            'ok'    => back()->with('success', 'Peminjaman disetujui. Klik "Sudah diambil" saat bukunya diserahkan.'),
            'habis' => back()->with('error', 'Stok buku habis. Tolak pengajuan ini atau tambah stok dulu.'),
            default => back()->with('error', 'Pengajuan ini sudah diproses.'),
        };
    }

    // buku diserahkan ke anggota, masa pinjam mulai dihitung
    public function pickup(Loan $loan)
    {
        $berhasil = Loan::whereKey($loan->id)->where('status', 'siap_diambil')->update([
            'status' => 'dipinjam',
            'loan_date' => today(),
            'due_date' => today()->addDays(config('perpustakaan.masa_pinjam')),
        ]);

        if (! $berhasil) {
            return back()->with('error', 'Peminjaman ini tidak sedang menunggu diambil.');
        }

        $loan->refresh();
        $loan->user->notify(new Pemberitahuan(
            'Selamat membaca',
            "{$loan->book->title} harus kembali paling lambat {$loan->due_date->translatedFormat('d M Y')}.",
            route('dashboard', [], false),
        ));

        return back()->with('success', 'Buku diserahkan. Jatuh tempo '.$loan->due_date->translatedFormat('d M Y').'.');
    }

    public function reject(Request $request, Loan $loan, AntreanBuku $antrean)
    {
        $data = $request->validate(['reject_reason' => ['required', 'string', 'max:300']]);

        $berhasil = Loan::whereKey($loan->id)->where('status', 'diajukan')
            ->update(['status' => 'ditolak', 'reject_reason' => $data['reject_reason']]);

        if (! $berhasil) {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $loan->user->notify(new Pemberitahuan(
            'Peminjaman ditolak',
            "Pengajuan {$loan->book->title} ditolak. Alasan: {$data['reject_reason']}",
            route('dashboard', [], false),
        ));

        $loan->refresh()->bereskanKtm();
        $antrean->proses($loan->book_id);

        return back()->with('success', 'Pengajuan peminjaman ditolak.');
    }
}
