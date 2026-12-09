<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file("image")->store('images', 'public');
        } else {
            $validated['image'] = null;
        }

        $request->user()->reviews()->create([
            'book_id' => $book->id,
            'rating' => $validated['rating'],
            'date' => Carbon::now()->translatedFormat('d F Y'),
            'comment' => $validated['comment'],
            'image' => $validated['image']
        ]);

        return back()->with('success', 'Ulasan berhasil ditambahkan.');
    }

    public function update(Request $request, Book $book, Review $review)
    {
        // Make sure this review actually belongs to this book.
        $review = $book->reviews()
            ->whereKey($review->id)
            ->firstOrFail();

        abort_unless(
            (int) $review->user_id === (int) $request->user()->id,
            403
        );

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'nullable|boolean',
        ]);

        $oldImage = $review->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('reviews', 'public');
        } elseif ($request->boolean('remove_image')) {
            $validated['image'] = null;
        }

        unset($validated['remove_image']);

        $review->update($validated);

        if (
            $oldImage &&
            ($request->hasFile('image') || $request->boolean('remove_image'))
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        return back()->with('success', 'Ulasan berhasil diperbarui.');
    }

    public function destroy(Request $request, Book $book, Review $review)
    {
        $review = $book->reviews()
            ->whereKey($review->id)
            ->firstOrFail();

        abort_unless(
            $request->user()->isAdmin() || (int) $review->user_id === (int) $request->user()->id,
            403
        );

        if ($review->image) {
            Storage::disk('public')->delete($review->image);
        }

        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}