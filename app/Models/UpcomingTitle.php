<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UpcomingTitle extends Model
{
    protected $fillable = ['category_id', 'title', 'author', 'description', 'cover', 'expected_date'];

    protected $casts = ['expected_date' => 'date'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // anggota yang minta diingatkan saat bukunya tersedia
    public function peminat()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    // yang paling dekat tanggalnya di depan, yang belum bertanggal di belakang
    public function scopeUrut(Builder $query): void
    {
        $query->orderByRaw('expected_date is null')->orderBy('expected_date')->orderBy('title');
    }

    public function perkiraan(): string
    {
        return match (true) {
            $this->expected_date === null => 'Tanggal menyusul',
            $this->expected_date->lte(today()) => 'Segera tersedia',
            default => 'Perkiraan '.$this->expected_date->translatedFormat('d M Y'),
        };
    }
}
