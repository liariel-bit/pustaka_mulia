<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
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

    public function show(Book $book)
    {
        $book->load('category');

        $related = Book::with('category')
            ->where('category_id', $book->category_id)
            ->whereKeyNot($book->id)
            ->inRandomOrder()->take(4)->get();

        return view('catalog.show', compact('book', 'related'));
    }
}
