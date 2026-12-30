<?php

namespace App\Http\Controllers;

use App\Models\UpcomingTitle;
use Illuminate\Http\Request;

class UpcomingTitleController extends Controller
{
    public function index(Request $request)
    {
        return view('upcoming.index', [
            'titles' => UpcomingTitle::with('category')->withCount('peminat')->urut()->paginate(12),
            'diingatkan' => $request->user()
                ? $request->user()->upcomingTitles()->pluck('upcoming_titles.id')->all()
                : [],
        ]);
    }

    // nyalakan atau matikan pengingat
    public function remind(Request $request, UpcomingTitle $upcoming)
    {
        if ($request->user()->isAdmin()) {
            return back()->with('error', 'Pengingat hanya untuk anggota.');
        }

        $hasil = $upcoming->peminat()->toggle($request->user()->id);

        return back()->with('success', $hasil['attached']
            ? "Kami beri tahu saat {$upcoming->title} tersedia."
            : "Pengingat {$upcoming->title} dimatikan.");
    }
}
