<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'category',
        'price',
        'cover',
    ];

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function bookCategories(): BelongsToMany
    {
        return $this->belongsToMany(
            BookCategory::class,
            'book_category_book',
            'book_id',
            'book_category_id'
        );
    }
}