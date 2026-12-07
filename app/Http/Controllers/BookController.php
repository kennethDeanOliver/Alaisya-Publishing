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

    public function bookCatalog(Request $request)
    {
        $search = $request->query('search', '');
        $category = $request->query('category', 'Semua');

        $books = Book::where('title', 'like', '%' . $search . '%')
            ->when($category !== 'Semua', function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->orderBy('id')
            ->paginate(2)
            ->withQueryString();

        return view('book.catalog', compact('books'));
    }

    public function bookPublishing()
    {
        return view('book.publishing');
    }
}