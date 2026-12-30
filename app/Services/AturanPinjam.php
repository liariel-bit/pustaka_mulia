<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;

class AturanPinjam
{
    public function __construct(private AntreanBuku $antrean) {}

    // null berarti akun ini boleh meminjam
    public function alasanAkun(User $user): ?string
    {
        if ($user->isAdmin()) {
            return 'Akun admin tidak bisa meminjam buku.';
        }

        if ($user->loans()->terlambat()->exists()) {
            return 'Kamu punya buku yang terlambat. Kembalikan dulu sebelum meminjam lagi.';
        }

        if ($user->loans()->dendaBelumLunas()->exists()) {
            return 'Kamu punya denda atau biaya ganti yang belum lunas. Bayar dulu ke petugas perpustakaan.';
        }

        $maks = config('perpustakaan.maks_pinjam');

        if ($user->loans()->aktif()->count() >= $maks) {
            return "Batas peminjaman {$maks} buku sudah tercapai.";
        }

        return null;
    }

    public function alasanDitolak(User $user, Book $book): ?string
    {
        $masihAktif = $user->loans()
            ->where('book_id', $book->id)
            ->aktif()
            ->exists();

        if ($masihAktif) {
            return 'Kamu sudah mengajukan atau sedang meminjam buku ini.';
        }

        if ($pesan = $this->alasanAkun($user)) {
            return $pesan;
        }

        if ($this->antrean->bisaDipinjam($book, $user)) {
            return null;
        }

        return $book->stock < 1
            ? 'Stok buku habis. Kamu bisa masuk antrean.'
            : 'Stok yang ada sedang ditahan untuk antrean. Kamu bisa masuk antrean.';
    }
}
