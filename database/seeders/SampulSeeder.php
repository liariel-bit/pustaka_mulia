<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SampulSeeder extends Seeder
{
    public function run(): void
    {
        // hanya buku yang belum punya sampul
        foreach (Book::whereNull('cover')->orWhere('cover', '')->get() as $book) {
            try {
                $id = $this->cariSampul($book);

                if (! $id) {
                    $this->command?->warn("Tidak ketemu: {$book->title}");
                    continue;
                }

                $image = Http::timeout(30)->get("https://covers.openlibrary.org/b/id/{$id}-L.jpg")->throw();

                $path = "covers/openlibrary-{$id}.jpg";
                Storage::disk('public')->put($path, $image->body());
                $book->forceFill(['cover' => $path])->save();

                $this->command?->info("Sampul masuk: {$book->title}");
            } catch (Throwable $e) {
                $this->command?->error("Gagal: {$book->title} ({$e->getMessage()})");
            }
        }
    }

    // coba dari pencarian paling ketat, lalu makin longgar
    private function cariSampul(Book $book): ?int
    {
        $judul = trim(explode(':', $book->title)[0]);
        $penulis = trim(explode(' dan ', $book->author)[0]);

        $percobaan = [
            ['title' => $book->title, 'author' => $book->author],
            ['title' => $judul, 'author' => $penulis],
            ['q' => "{$judul} {$penulis}"],
        ];

        foreach ($percobaan as $query) {
            $docs = Http::timeout(20)->get('https://openlibrary.org/search.json', $query + [
                'fields' => 'cover_i',
                'limit' => 10,
            ])->throw()->json('docs', []);

            if ($id = collect($docs)->pluck('cover_i')->filter()->first()) {
                return $id;
            }
        }

        return null;
    }
}
