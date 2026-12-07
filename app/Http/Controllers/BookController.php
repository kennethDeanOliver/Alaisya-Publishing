<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function book(Book $book)
    {
        $reviews = $book->reviews()->with('user')->get();
        return view('book.book', compact('book', 'reviews'));
    }

    public function bookCatalog()
    {
        $books = Book::orderBy('id')
            ->paginate(2)
            ->withQueryString();

        return view('book.catalog', compact('books'));
    }

    public function bookPublishing()
    {
        return view('book.publishing');
    }

    public function index(Request $request) {
        $search = $request->query('search', '');
        $books = Book::where('title', 'like', '%'.$search.'%')
        ->orderBy('id')->paginate(2)->withQueryString();
        return view('book.catalog' , compact('books'));
    }
}