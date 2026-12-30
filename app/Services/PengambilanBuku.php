<?php

namespace App\Services;

use App\Models\Loan;
use App\Notifications\Pemberitahuan;
use Illuminate\Support\Facades\DB;

class PengambilanBuku
{
    public function __construct(private AntreanBuku $antrean) {}

    // Buku yang sudah disetujui tidak jadi diambil: stok dikembalikan ke rak.
    public function lepas(Loan $loan, ?string $alasan = null): bool
    {
        $berhasil = DB::transaction(function () use ($loan, $alasan) {
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($loan->status !== 'siap_diambil') {
                return false;
            }

            $loan->update(['status' => 'dibatalkan', 'reject_reason' => $alasan]);
            $loan->book()->increment('stock');

            return true;
        });

        if ($berhasil) {
            $loan->refresh()->bereskanKtm();
            $this->antrean->proses($loan->book_id);
        }

        return $berhasil;
    }

    public function prosesKedaluwarsa(): void
    {
        $loans = Loan::with(['user', 'book'])
            ->where('status', 'siap_diambil')
            ->whereDate('pickup_deadline', '<', today())
            ->get();

        foreach ($loans as $loan) {
            if ($this->lepas($loan, 'Tidak diambil sampai batas waktu')) {
                $loan->user->notify(new Pemberitahuan(
                    'Peminjaman dibatalkan',
                    "{$loan->book->title} tidak diambil sampai batas waktu. Kamu bisa mengajukan lagi.",
                    route('catalog.show', $loan->book, false),
                ));
            }
        }
    }
}
