<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BookQueue;
use App\Models\Loan;
use App\Models\User;
use App\Notifications\Pemberitahuan;
use Illuminate\Support\Facades\DB;

class AntreanBuku
{
    // stok yang belum dipesan pengajuan lain dan belum ditahan untuk antrean
    private function sisa(Book $book): int
    {
        return $book->stock
            - Loan::where('book_id', $book->id)->where('status', 'diajukan')->count()
            - BookQueue::where('book_id', $book->id)->where('expires_at', '>', now())->count();
    }

    public function bisaDipinjam(Book $book, User $user): bool
    {
        if ($book->stock < 1) {
            return false;
        }

        $antrean = BookQueue::where('book_id', $book->id)->get();

        if ($antrean->firstWhere('user_id', $user->id)?->giliranTiba()) {
            return true;
        }

        return $antrean->isEmpty() || $this->sisa($book) > 0;
    }

    // Dipanggil setiap kali stok mungkin bebas: beri giliran ke anggota terdepan.
    public function proses(int $bookId): void
    {
        DB::transaction(function () use ($bookId) {
            $book = Book::lockForUpdate()->find($bookId);

            if (! $book) {
                return;
            }

            // yang tidak mengajukan sampai batas waktu keluar dari antrean
            BookQueue::where('book_id', $book->id)->where('expires_at', '<=', now())->delete();

            $sisa = $this->sisa($book);

            if ($sisa < 1) {
                return;
            }

            $giliran = BookQueue::with('user')
                ->where('book_id', $book->id)
                ->whereNull('notified_at')
                ->oldest('id')->take($sisa)->get();

            foreach ($giliran as $antrean) {
                $batas = now()->addDays(config('perpustakaan.lama_tahan_antrean'));
                $antrean->update(['notified_at' => now(), 'expires_at' => $batas]);

                $antrean->user->notify(new Pemberitahuan(
                    'Giliranmu tiba',
                    "{$book->title} sudah tersedia. Ajukan peminjaman sebelum {$batas->translatedFormat('d M Y H:i')}.",
                    route('catalog.show', $book, false),
                ));
            }
        });
    }

    public function prosesKedaluwarsa(): void
    {
        BookQueue::where('expires_at', '<=', now())->distinct()->pluck('book_id')
            ->each(fn ($id) => $this->proses($id));
    }
}
