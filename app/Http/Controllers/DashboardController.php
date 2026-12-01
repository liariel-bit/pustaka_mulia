<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('dashboard', [
            'loans' => $user->loans()->with('book')->latest()->take(10)->get(),
            'active' => $user->loans()->where('status', 'dipinjam')->count(),
            'total' => $user->loans()->count(),
            'fines' => (int) $user->loans()->sum('fine'),
        ]);
    }
}
