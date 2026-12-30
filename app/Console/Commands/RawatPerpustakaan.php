<?php

namespace App\Console\Commands;

use App\Models\Loan;
use App\Models\User;
use App\Services\AntreanBuku;
use App\Services\PengambilanBuku;
use App\Services\PengingatJatuhTempo;
use Illuminate\Console\Command;

class RawatPerpustakaan extends Command
{
    protected $signature = 'perpus:rawat';

    protected $description = 'Lepas buku yang tidak diambil, geser antrean, kirim pengingat, dan hapus foto KTM yang tidak dibutuhkan';

    public function handle(PengambilanBuku $pengambilan, AntreanBuku $antrean, PengingatJatuhTempo $pengingat): int
    {
        $pengambilan->prosesKedaluwarsa();
        $antrean->prosesKedaluwarsa();

        User::where('role', 'anggota')->where('is_active', true)
            ->whereHas('loans', fn ($q) => $q->where('status', 'dipinjam'))
            ->each(fn (User $user) => $pengingat->untuk($user));

        $dihapus = 0;
        Loan::whereNotNull('ktm_photo')->eachById(function (Loan $loan) use (&$dihapus) {
            $dihapus += (int) $loan->bereskanKtm();
        });

        $this->info("Selesai. {$dihapus} foto KTM yang tidak dibutuhkan lagi dihapus.");

        return self::SUCCESS;
    }
}
