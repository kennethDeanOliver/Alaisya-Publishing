<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Create pivot table
        Schema::create('article_category_article', function (Blueprint $table) {

            $table->foreignId('article_id')
                ->constrained('articles')
                ->cascadeOnDelete();

            $table->foreignId('article_category_id')
                ->constrained('article_categories')
                ->cascadeOnDelete();

            $table->primary(['article_id', 'article_category_id']);
        });

        // Transfer existing article categories into the new tables.
        foreach (DB::table('articles')->get(['id', 'category']) as $article) {

            $name = trim((string) $article->category);

            if ($name === '') {
                continue;
            }

            // Add category if it doesn't exist.
            DB::table('article_categories')->insertOrIgnore([
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Get category ID.
            $categoryId = DB::table('article_categories')
                ->where('name', $name)
                ->value('id');

            // Connect article with category.
            DB::table('article_category_article')->insertOrIgnore([
                'article_id' => $article->id,
                'article_category_id' => $categoryId,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('article_category_article');
    }
};