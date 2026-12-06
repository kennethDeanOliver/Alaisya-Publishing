<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $article = Article::first();

        if ($article) {
            Comment::create([
                'article_id' => $article->id,
                'name' => 'Andi Pratama',
                'date' => '15 November 2025',
                'comment' => 'Artikel yang sangat menarik! Penjelasannya mudah dipahami dan memberikan perspektif baru.',
            ]);

            Comment::create([
                'article_id' => $article->id,
                'name' => 'Dewi Anggraini',
                'date' => '12 November 2025',
                'comment' => 'Saya sangat setuju dengan pembahasannya. Semoga ada artikel menarik lainnya seperti ini.',
            ]);
        }
    }
}