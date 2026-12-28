<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Database\Seeder;

class BookCategorySeeder extends Seeder
{
    public function run(): void
    {
        // Get all existing books.
        $books = Book::all();

        foreach ($books as $book) {

            // Get the category from the existing book.
            $categoryName = trim((string) $book->category);

            if ($categoryName === '') {
                continue;
            }

            // Create the category if it doesn't exist.
            $category = BookCategory::firstOrCreate([
                'name' => $categoryName,
            ]);

            // Connect the book with its category.
            $book->bookCategories()->syncWithoutDetaching([
                $category->id,
            ]);
        }
    }
}