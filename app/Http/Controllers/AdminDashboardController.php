<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Peminjaman per bulan, 6 bulan terakhir.
        // startOfMonth() harus lebih dulu supaya bulan tidak dobel saat tanggal 29-31
        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));

        $counts = Loan::selectRaw("DATE_FORMAT(loan_date, '%Y-%m') as ym, COUNT(*) as total")
            ->disetujui()
            ->where('loan_date', '>=', $months->first())
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $chart = $months->map(fn ($m) => [
            'label' => $m->translatedFormat('M'),
            'value' => (int) ($counts[$m->format('Y-m')] ?? 0),
        ]);

        return view('admin.dashboard', [
            // akun contoh dari seeder yang passwordnya belum diganti
            'akunLemah' => User::whereIn('email', ['admin@perpus.test', 'budi@perpus.test'])
                ->where('is_active', true)->get()
                ->filter(fn ($u) => Hash::check('password', $u->password)),
            'stats' => [
                'books' => Book::count(),
                'members' => User::where('role', 'anggota')->count(),
                'active' => Loan::where('status', 'dipinjam')->count(),
                // sama dengan tab "Terlambat" di halaman Peminjaman
                'overdue' => Loan::terlambat()->count(),
            ],
            'chart' => $chart,
            'chartMax' => max(1, $chart->max('value')),
            'byCategory' => Category::withCount('books')->orderByDesc('books_count')->take(6)->get(),
            'recent' => Loan::with(['user', 'book'])->latest()->take(6)->get(),
        ]);
    }
}
