<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'latest' => Book::with('category')->latest()->take(8)->get(),
            'popular' => Book::with('category')->withCount('loans')
                ->orderByDesc('loans_count')->orderBy('title')->take(4)->get(),
            'categories' => Category::withCount('books')->orderByDesc('books_count')->take(6)->get(),
            'stats' => [
                'books' => Book::count(),
                'members' => User::where('role', 'anggota')->count(),
                'loans' => Loan::count(),
            ],
        ]);
    }
}
