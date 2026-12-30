<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookQueue extends Model
{
    protected $fillable = ['user_id', 'book_id', 'notified_at', 'expires_at'];

    protected $casts = [
        'notified_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // buku sedang ditahan untuk anggota ini
    public function giliranTiba(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isFuture();
    }

    public function posisi(): int
    {
        return self::where('book_id', $this->book_id)->where('id', '<=', $this->id)->count();
    }
}
