<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Database\Seeder;

class ArticleCategorySeeder extends Seeder
{
    public function run(): void
    {
        // Get all existing articles.
        $articles = Article::all();

        foreach ($articles as $article) {

            // Get the category from the existing article.
            $categoryName = trim((string) $article->category);

            if ($categoryName === '') {
                continue;
            }

            // Create the category if it doesn't exist.
            $category = ArticleCategory::firstOrCreate([
                'name' => $categoryName,
            ]);

            // Connect the article with its category.
            $article->articleCategories()->syncWithoutDetaching([
                $category->id,
            ]);
        }
    }
}