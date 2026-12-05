<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function book(Book $book) {
        return view('book.book', compact('book'));
    }

    public function bookCatalog() {
        $books = Book::all();
        return view('book.catalog', compact('books'));
    }

    public function bookPublishing() {
        return view('book.publishing');
    }
}
