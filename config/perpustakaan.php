<?php

// Aturan perpustakaan. Cukup ubah angka di sini kalau aturannya berubah.
return [
    'masa_pinjam' => 7,          // hari
    'maks_pinjam' => 3,          // buku per anggota (pengajuan + siap diambil + dipinjam)
    'denda_per_hari' => 1000,    // rupiah
    'maks_denda' => 50000,       // rupiah, batas denda telat per buku (di luar biaya ganti)
    'batas_ambil' => 2,          // hari, waktu mengambil buku setelah disetujui
    'maks_perpanjang' => 1,      // kali per peminjaman
    'lama_perpanjang' => 7,      // hari
    'lama_tahan_antrean' => 2,   // hari, waktu untuk mengajukan setelah giliran antrean tiba
    'ingatkan_sebelum' => 2,     // hari sebelum jatuh tempo
];
