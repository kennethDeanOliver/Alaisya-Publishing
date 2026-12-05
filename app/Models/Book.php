<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'id',
        'title',
        'author',
        'category',
        'price',
        'cover'
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }
}
