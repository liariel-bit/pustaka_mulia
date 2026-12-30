<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookQueue;
use App\Services\AntreanBuku;
use Illuminate\Http\Request;

class BookQueueController extends Controller
{
    public function __construct(private AntreanBuku $antrean) {}

    public function store(Request $request, Book $book)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return back()->with('error', 'Akun admin tidak bisa masuk antrean.');
        }

        if ($user->loans()->where('book_id', $book->id)->aktif()->exists()) {
            return back()->with('error', 'Kamu sudah mengajukan atau sedang meminjam buku ini.');
        }

        if ($this->antrean->bisaDipinjam($book, $user)) {
            return back()->with('error', 'Buku ini masih tersedia, langsung pinjam saja.');
        }

        $antrean = BookQueue::firstOrCreate(['user_id' => $user->id, 'book_id' => $book->id]);

        return back()->with('success', "Kamu ada di antrean nomor {$antrean->posisi()}. Kami beri tahu saat giliranmu tiba.");
    }

    public function destroy(Request $request, Book $book)
    {
        BookQueue::where('user_id', $request->user()->id)->where('book_id', $book->id)->delete();
        $this->antrean->proses($book->id);

        return back()->with('success', 'Kamu sudah keluar dari antrean.');
    }
}
