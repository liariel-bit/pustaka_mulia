<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Loan extends Model
{
    // masih berjalan: dihitung ke batas pinjam
    public const AKTIF = ['diajukan', 'siap_diambil', 'dipinjam'];

    // buku benar-benar sudah diserahkan ke anggota
    public const TERJADI = ['dipinjam', 'dikembalikan', 'hilang', 'rusak'];

    protected $fillable = [
        'user_id', 'book_id', 'loan_date', 'due_date',
        'return_requested_at', 'return_date', 'status', 'fine', 'fine_paid_at',
        'reject_reason', 'extended_count', 'pickup_deadline', 'replacement_fee',
        'nim', 'prodi', 'phone', 'ktm_photo',
    ];

    protected $casts = [
        'loan_date' => 'date',
        'due_date' => 'date',
        'return_requested_at' => 'datetime',
        'return_date' => 'date',
        'fine' => 'integer',
        'fine_paid_at' => 'datetime',
        'extended_count' => 'integer',
        'pickup_deadline' => 'date',
        'replacement_fee' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function scopeDisetujui(Builder $query): void
    {
        $query->whereIn('status', self::TERJADI);
    }

    public function scopeAktif(Builder $query): void
    {
        $query->whereIn('status', self::AKTIF);
    }

    public function sudahTerjadi(): bool
    {
        return in_array($this->status, self::TERJADI);
    }

    public function scopeTerlambat(Builder $query): void
    {
        $query->where('status', 'dipinjam')->whereDate('due_date', '<', today());
    }

    public function scopeDendaBelumLunas(Builder $query): void
    {
        $query->where('fine', '>', 0)->whereNull('fine_paid_at');
    }

    public function punyaDendaBelumLunas(): bool
    {
        return $this->fine > 0 && ! $this->fine_paid_at;
    }

    public function hariTerlambat(): int
    {
        return $this->status === 'dipinjam'
            ? (int) max(0, $this->due_date->diffInDays(today(), false))
            : 0;
    }

    // denda yang masih berjalan selama buku belum diterima petugas
    public function dendaBerjalan(): int
    {
        return min(
            $this->hariTerlambat() * config('perpustakaan.denda_per_hari'),
            config('perpustakaan.maks_denda'),
        );
    }

    // Foto KTM hanya disimpan selama urusan peminjamannya belum selesai.
    public function bereskanKtm(): bool
    {
        if (! $this->ktm_photo || in_array($this->status, self::AKTIF) || $this->punyaDendaBelumLunas()) {
            return false;
        }

        Storage::disk('local')->delete($this->ktm_photo);
        $this->update(['ktm_photo' => null]);

        return true;
    }

    // null berarti boleh diperpanjang
    public function alasanTidakBisaPerpanjang(): ?string
    {
        return match (true) {
            $this->status !== 'dipinjam' => 'Buku ini tidak sedang kamu pinjam.',
            $this->return_requested_at !== null => 'Pengembalian buku ini sedang diproses.',
            $this->hariTerlambat() > 0 => 'Peminjaman yang sudah terlambat tidak bisa diperpanjang.',
            $this->extended_count >= config('perpustakaan.maks_perpanjang') => 'Batas perpanjangan sudah tercapai.',
            BookQueue::where('book_id', $this->book_id)->exists() => 'Buku ini sedang ditunggu anggota lain.',
            default => null,
        };
    }
}
