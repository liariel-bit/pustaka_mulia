<?php

namespace App\Http\Controllers;

use App\Models\BookQueue;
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
            'loans' => $user->loans()->with('book')->latest()->latest('id')->get(),
            'active' => $user->loans()->where('status', 'dipinjam')->count(),
            'total' => $user->loans()->disetujui()->count(),
            'unpaid' => (int) $user->loans()->dendaBelumLunas()->sum('fine'),
            'queues' => BookQueue::with('book')->where('user_id', $user->id)->oldest('id')->get(),
        ]);
    }
}
