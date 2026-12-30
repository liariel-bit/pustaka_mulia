<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookQueue;
use App\Models\Category;
use App\Services\AntreanBuku;
use App\Services\AturanPinjam;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')->denganRating()
            ->when($request->q, fn ($query, $q) => $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")->orWhere('author', 'like', "%{$q}%");
            }))
            ->when($request->category, fn ($query, $c) => $query->where('category_id', $c))
            ->when($request->available, fn ($query) => $query->where('stock', '>', 0))
            ->when($request->sort === 'terbaru', fn ($query) => $query->latest(), fn ($query) => $query->orderBy('title'))
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('catalog.index', compact('books', 'categories'));
    }

    public function show(Book $book, AturanPinjam $aturan, AntreanBuku $antreanBuku)
    {
        $book->load('category');
        $user = auth()->user();

        $related = Book::with('category')->denganRating()
            ->where('category_id', $book->category_id)
            ->whereKeyNot($book->id)
            ->inRandomOrder()->take(4)->get();

        return view('catalog.show', [
            'book' => $book,
            'related' => $related,
            'pinjamanAktif' => $user?->loans()->where('book_id', $book->id)
                ->aktif()->latest('id')->first(),
            'alasanAkun' => $user ? $aturan->alasanAkun($user) : null,
            'bisaDipinjam' => $user ? $antreanBuku->bisaDipinjam($book, $user) : false,
            'antreanSaya' => $user ? BookQueue::where('user_id', $user->id)->where('book_id', $book->id)->first() : null,
            'jumlahAntrean' => BookQueue::where('book_id', $book->id)->count(),
        ]);
    }
}
