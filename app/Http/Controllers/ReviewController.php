<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReviewController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
        ]);

        $book->reviews()->create([
            'name' => $validated['name'],
            'rating' => $validated['rating'],
            'date' => Carbon::now()->translatedFormat('d F Y'),
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Ulasan berhasil ditambahkan.');
    }
}