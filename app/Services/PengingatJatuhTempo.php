<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\User;
use App\Notifications\Pemberitahuan;

class PengingatJatuhTempo
{
    public function untuk(User $user): void
    {
        $batas = today()->addDays(config('perpustakaan.ingatkan_sebelum'));

        $loans = $user->loans()->with('book')
            ->where('status', 'dipinjam')
            ->whereNull('return_requested_at')
            ->whereDate('due_date', '<=', $batas)
            ->get();

        foreach ($loans as $loan) {
            $this->kirim($user, $loan);
        }
    }

    private function kirim(User $user, Loan $loan): void
    {
        $telat = $loan->hariTerlambat() > 0;
        $kunci = ($telat ? 'telat' : 'tempo')."-{$loan->id}-{$loan->due_date->toDateString()}";

        if ($user->notifications()->where('data', 'like', '%"'.$kunci.'"%')->exists()) {
            return;
        }

        $tanggal = $loan->due_date->translatedFormat('d M Y');
        $denda = number_format(config('perpustakaan.denda_per_hari'), 0, ',', '.');

        $user->notify(new Pemberitahuan(
            $telat ? 'Buku terlambat' : 'Segera jatuh tempo',
            $telat
                ? "{$loan->book->title} seharusnya kembali {$tanggal}. Denda Rp{$denda} per hari sampai buku diterima petugas."
                : "{$loan->book->title} harus kembali paling lambat {$tanggal}.",
            route('dashboard', [], false),
            $kunci,
        ));
    }
}
