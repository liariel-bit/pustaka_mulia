<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\UpcomingTitle;
use App\Notifications\Pemberitahuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class AdminUpcomingTitleController extends Controller
{
    private function validasi(Request $request): array
    {
        return $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'author'        => ['required', 'string', 'max:255'],
            'category_id'   => ['required', 'exists:categories,id'],
            'expected_date' => ['nullable', 'date'],
            'description'   => ['nullable', 'string', 'max:2000'],
            'cover'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    public function index()
    {
        return view('admin.upcoming.index', [
            'titles' => UpcomingTitle::with('category')->withCount('peminat')->urut()->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.upcoming.form', ['item' => null, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        UpcomingTitle::create($data);

        return redirect()->route('admin.upcoming.index')->with('success', 'Upcoming title ditambahkan.');
    }

    public function edit(UpcomingTitle $upcoming)
    {
        return view('admin.upcoming.form', ['item' => $upcoming, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, UpcomingTitle $upcoming)
    {
        $data = $this->validasi($request);
        unset($data['cover']);

        if ($request->hasFile('cover')) {
            $sampulLama = $upcoming->cover;
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $upcoming->update($data);

        if (! empty($sampulLama)) {
            Storage::disk('public')->delete($sampulLama);
        }

        return redirect()->route('admin.upcoming.index')->with('success', 'Upcoming title diperbarui.');
    }

    public function destroy(UpcomingTitle $upcoming)
    {
        $upcoming->delete();

        if ($upcoming->cover) {
            Storage::disk('public')->delete($upcoming->cover);
        }

        return back()->with('success', 'Upcoming title dihapus.');
    }

    // bukunya sudah datang: pindahkan ke katalog, lalu kabari peminatnya
    public function publish(Request $request, UpcomingTitle $upcoming)
    {
        $data = $request->validate(['stock' => ['required', 'integer', 'min:1', 'max:1000']]);

        $hasil = DB::transaction(function () use ($upcoming, $data) {
            // dikunci supaya klik ganda tidak membuat dua buku
            $upcoming = UpcomingTitle::lockForUpdate()->find($upcoming->id);

            if (! $upcoming) {
                return null;
            }

            $book = Book::create($upcoming->only(['category_id', 'title', 'author', 'description', 'cover'])
                + ['stock' => $data['stock']]);
            $peminat = $upcoming->peminat()->get();
            $upcoming->delete();

            return [$book, $peminat];
        });

        if (! $hasil) {
            return back()->with('error', 'Buku ini sudah dipindahkan ke katalog.');
        }

        [$book, $peminat] = $hasil;

        Notification::send($peminat, new Pemberitahuan(
            'Buku yang kamu tunggu sudah ada',
            "{$book->title} sudah masuk katalog dan bisa dipinjam.",
            route('catalog.show', $book, false),
        ));

        return redirect()->route('admin.upcoming.index')
            ->with('success', "{$book->title} masuk katalog. {$peminat->count()} anggota diberi tahu.");
    }
}
