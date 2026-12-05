<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $book = Book::first();

        if ($book) {
            Review::create([
                'book_id' => $book->id,
                'name' => 'Andi Pratama',
                'rating' => 5,
                'date' => '15 November 2025',
                'comment' => 'Buku yang sangat menarik dan mudah dipahami. Penjelasannya runtut dan memberikan banyak wawasan baru.',
            ]);

            Review::create([
                'book_id' => $book->id,
                'name' => 'Dewi Anggraini',
                'rating' => 4,
                'date' => '10 November 2025',
                'comment' => 'Kontennya bagus dan bermanfaat. Beberapa bagian cukup padat, tetapi secara keseluruhan saya menikmati buku ini.',
            ]);
        }
    }
}