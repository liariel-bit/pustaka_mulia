<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        // [judul, penulis, tahun terbit pertama]
        $data = [
            'Fiksi' => [['Laskar Pelangi', 'Andrea Hirata', 2005], ['Bumi Manusia', 'Pramoedya Ananta Toer', 1980], ['Negeri 5 Menara', 'Ahmad Fuadi', 2009], ['Pulang', 'Leila S. Chudori', 2012]],
            'Fantasi' => [['Harry Potter and the Philosopher\'s Stone', 'J.K. Rowling', 1997], ['The Hobbit', 'J.R.R. Tolkien', 1937], ['Bumi', 'Tere Liye', 2014]],
            'Fiksi Ilmiah' => [['Dune', 'Frank Herbert', 1965], ['The Martian', 'Andy Weir', 2011], ['Fahrenheit 451', 'Ray Bradbury', 1953]],
            'Misteri' => [['And Then There Were None', 'Agatha Christie', 1939], ['A Study in Scarlet', 'Arthur Conan Doyle', 1887], ['The Da Vinci Code', 'Dan Brown', 2003]],
            'Romansa' => [['Pride and Prejudice', 'Jane Austen', 1813], ['Dilan: Dia adalah Dilanku Tahun 1990', 'Pidi Baiq', 2014], ['Perahu Kertas', 'Dee Lestari', 2009]],
            'Sejarah' => [['Sapiens', 'Yuval Noah Harari', 2011], ['Guns, Germs, and Steel', 'Jared Diamond', 1997]],
            'Pengembangan Diri' => [['Atomic Habits', 'James Clear', 2018], ['Filosofi Teras', 'Henry Manampiring', 2018]],
            'Teknologi' => [['Clean Code', 'Robert C. Martin', 2008], ['The Pragmatic Programmer', 'Andrew Hunt dan David Thomas', 1999]],
            'Sains' => [['A Brief History of Time', 'Stephen Hawking', 1988], ['Cosmos', 'Carl Sagan', 1980]],
        ];

        foreach ($data as $namaKategori => $books) {
            $category = Category::firstOrCreate(['name' => $namaKategori]);

            foreach ($books as [$title, $author, $year]) {
                // judul yang sudah ada dilewati, jadi aman dijalankan ulang
                if (Book::where('title', $title)->exists()) {
                    continue;
                }

                // dibuat bertanggal mundur supaya buku buatanmu tetap tampil di etalase "Baru masuk"
                Book::forceCreate([
                    'category_id' => $category->id,
                    'title' => $title,
                    'author' => $author,
                    'year' => $year,
                    'stock' => 3,
                    'created_at' => now()->subYear(),
                ]);
            }
        }
    }
}
