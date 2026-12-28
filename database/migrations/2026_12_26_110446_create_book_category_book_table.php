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
        Schema::create('book_category_book', function (Blueprint $table) {

            $table->foreignId('book_id')
                ->constrained('books')
                ->cascadeOnDelete();

            $table->foreignId('book_category_id')
                ->constrained('book_categories')
                ->cascadeOnDelete();

            $table->primary(['book_id', 'book_category_id']);
        });

        // Transfer existing book categories into the new tables.
        foreach (DB::table('books')->get(['id', 'category']) as $book) {

            $name = trim((string) $book->category);

            if ($name === '') {
                continue;
            }

            // Add category if it doesn't exist.
            DB::table('book_categories')->insertOrIgnore([
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Get category ID.
            $categoryId = DB::table('book_categories')
                ->where('name', $name)
                ->value('id');

            // Connect book with category.
            DB::table('book_category_book')->insertOrIgnore([
                'book_id' => $book->id,
                'book_category_id' => $categoryId,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('book_category_book');
    }
};