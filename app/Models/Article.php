<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Article extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'category',
        'author',
        'date',
        'excerpt',
        'content',
        'image',
        'read_time',
        'featured',
    ];

    protected $casts = [
        'featured' => 'boolean',
    ];

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function articleCategories(): BelongsToMany
    {
        return $this->belongsToMany(
            ArticleCategory::class,
            'article_category_article',
            'article_id',
            'article_category_id'
        );
    }
}