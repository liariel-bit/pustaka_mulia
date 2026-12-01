<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Peminjaman per bulan, 6 bulan terakhir
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->startOfMonth());

        $counts = Loan::selectRaw("DATE_FORMAT(loan_date, '%Y-%m') as ym, COUNT(*) as total")
            ->where('loan_date', '>=', $months->first())
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $chart = $months->map(fn ($m) => [
            'label' => $m->translatedFormat('M'),
            'value' => (int) ($counts[$m->format('Y-m')] ?? 0),
        ]);

        return view('admin.dashboard', [
            'stats' => [
                'books' => Book::count(),
                'members' => User::where('role', 'anggota')->count(),
                'active' => Loan::where('status', 'dipinjam')->count(),
                'overdue' => Loan::where('status', 'dipinjam')->whereDate('due_date', '<', today())->count(),
            ],
            'chart' => $chart,
            'chartMax' => max(1, $chart->max('value')),
            'byCategory' => Category::withCount('books')->orderByDesc('books_count')->take(6)->get(),
            'recent' => Loan::with(['user', 'book'])->latest()->take(6)->get(),
        ]);
    }
}
