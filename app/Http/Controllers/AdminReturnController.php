<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Notifications\Pemberitahuan;
use App\Services\AntreanBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReturnController extends Controller
{
    // Terima buku. Bisa dilakukan walau anggota belum mengajukan pengembalian.
    public function approve(Loan $loan, AntreanBuku $antrean)
    {
        $denda = DB::transaction(function () use ($loan) {
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($loan->status !== 'dipinjam') {
                return null;
            }

            // denda dihitung sampai buku benar-benar diterima
            $denda = $loan->dendaBerjalan();

            $loan->update([
                'return_date' => now(),
                'status'      => 'dikembalikan',
                'fine'        => $denda,
            ]);

            $loan->book()->increment('stock');

            return $denda;
        });

        if ($denda === null) {
            return back()->with('error', 'Pengembalian ini sudah dikonfirmasi sebelumnya.');
        }

        $rupiah = 'Rp'.number_format($denda, 0, ',', '.');

        $loan->user->notify(new Pemberitahuan(
            'Buku diterima',
            "{$loan->book->title} sudah kami terima.".($denda > 0 ? " Denda keterlambatan {$rupiah}, bayar ke petugas perpustakaan." : ' Terima kasih!'),
            route('dashboard', [], false),
        ));

        $loan->refresh()->bereskanKtm();
        $antrean->proses($loan->book_id);

        return back()->with('success', 'Buku diterima dan stok bertambah.'.($denda > 0 ? " Denda {$rupiah}." : ''));
    }

    // Buku hilang atau rusak: peminjaman ditutup dengan biaya ganti.
    public function damage(Request $request, Loan $loan, AntreanBuku $antrean)
    {
        $data = $request->validate([
            'kondisi' => ['required', 'in:hilang,rusak'],
            'replacement_fee' => ['required', 'integer', 'min:0', 'max:10000000'],
            'masih_layak' => ['nullable', 'boolean'],
        ]);

        // buku rusak ringan bisa langsung kembali ke rak
        $kembaliKeRak = $data['kondisi'] === 'rusak' && $request->boolean('masih_layak');

        $total = DB::transaction(function () use ($loan, $data, $kembaliKeRak) {
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($loan->status !== 'dipinjam') {
                return null;
            }

            $total = $loan->dendaBerjalan() + (int) $data['replacement_fee'];

            $loan->update([
                'return_date' => now(),
                'status' => $data['kondisi'],
                'replacement_fee' => $data['replacement_fee'],
                'fine' => $total,
            ]);

            if ($kembaliKeRak) {
                $loan->book()->increment('stock');
            }

            return $total;
        });

        if ($total === null) {
            return back()->with('error', 'Buku ini tidak sedang dipinjam.');
        }

        $rupiah = 'Rp'.number_format($total, 0, ',', '.');

        $loan->user->notify(new Pemberitahuan(
            'Buku dicatat '.$data['kondisi'],
            "{$loan->book->title} dicatat {$data['kondisi']}.".($total > 0 ? " Total yang harus dibayar {$rupiah}, bayar ke petugas perpustakaan." : ''),
            route('dashboard', [], false),
        ));

        $loan->refresh()->bereskanKtm();
        $antrean->proses($loan->book_id);

        return back()->with('success', "Buku dicatat {$data['kondisi']}. Tagihan {$rupiah}.");
    }

    public function payFine(Loan $loan)
    {
        $berhasil = Loan::whereKey($loan->id)->dendaBelumLunas()->update(['fine_paid_at' => now()]);

        if (! $berhasil) {
            return back()->with('error', 'Tidak ada denda yang perlu dilunasi.');
        }

        $loan->user->notify(new Pemberitahuan(
            'Denda lunas',
            'Pembayaran denda Rp'.number_format($loan->fine, 0, ',', '.')." untuk {$loan->book->title} sudah dicatat.",
            route('dashboard', [], false),
        ));

        $loan->refresh()->bereskanKtm();

        return back()->with('success', 'Denda ditandai lunas.');
    }
}
