<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'category_id', 'title', 'author', 'publisher',
        'year', 'isbn', 'stock', 'description', 'cover',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function queues()
    {
        return $this->hasMany(BookQueue::class);
    }

    // menambahkan reviews_avg_rating dan reviews_count untuk kartu buku
    public function scopeDenganRating(Builder $query): void
    {
        $query->withAvg('reviews', 'rating')->withCount('reviews');
    }
}
