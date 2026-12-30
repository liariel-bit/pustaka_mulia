<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $pernahPinjam = $book->loans()
            ->where('user_id', $request->user()->id)
            ->disetujui()
            ->exists();

        if (! $pernahPinjam) {
            return back()->with('error', 'Pinjam buku ini dulu sebelum memberi ulasan.');
        }

        $book->reviews()->updateOrCreate(
            ['user_id' => $request->user()->id],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null]
        );

        return back()->with('success', 'Ulasan berhasil disimpan.');
    }

    // penulisnya sendiri atau admin
    public function destroy(Request $request, Review $review)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $review->user_id === $user->id, 403);

        $review->delete();

        return back()->with('success', 'Ulasan dihapus.');
    }
}
