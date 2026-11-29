<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    \App\Models\User::create([
        'name' => 'Admin Perpustakaan',
        'email' => 'admin@perpus.test',
        'password' => bcrypt('password'),
        'role' => 'admin',
    ]);

    \App\Models\User::create([
        'name' => 'Budi Anggota',
        'email' => 'budi@perpus.test',
        'password' => bcrypt('password'),
        'role' => 'anggota',
    ]);

    $fiksi = \App\Models\Category::create(['name' => 'Fiksi']);
    $teknologi = \App\Models\Category::create(['name' => 'Teknologi']);

    \App\Models\Book::create([
        'category_id' => $fiksi->id,
        'title' => 'Laskar Pelangi',
        'author' => 'Andrea Hirata',
        'year' => 2005,
        'stock' => 5,
    ]);

    \App\Models\Book::create([
        'category_id' => $teknologi->id,
        'title' => 'Pemrograman Web dengan Laravel',
        'author' => 'Penulis Contoh',
        'year' => 2023,
        'stock' => 3,
    ]);
}
}
