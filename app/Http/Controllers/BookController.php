<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // PUBLIC: Book details
    public function book(Book $book)
    {
        $reviews = $book->reviews()->with('user')->get();

        return view('book.book', compact('book', 'reviews'));
    }

    // PUBLIC: Book catalog and search
    public function index(Request $request)
    {
        $search = $request->query('search', '');

        $books = Book::with('bookCategories')
            ->where('title', 'like', '%' . $search . '%')
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        return view('book.catalog', compact('books'));
    }

    // ADMIN: Display books and categories
    public function adminIndex(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $books = Book::with('bookCategories')
            ->orderByDesc('id')
            ->get();

        $categories = BookCategory::orderBy('name')->get();

        return view('admin.books', compact('books', 'categories'));
    }

    // ADMIN: Create book
    public function adminStore(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|string|max:255',

            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:book_categories,id',

            'cover_file' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $categories = BookCategory::whereIn(
            'id',
            $validated['category_ids'] ?? []
        )->get();

        $imagePath = $request->file('cover_file')
            ->store('books', 'public');

        $book = Book::create([
            'title' => $validated['title'],
            'author' => $validated['author'],
            'category' => $categories->first()?->name ?? 'Uncategorized',
            'price' => $validated['price'],
            'cover' => 'storage/' . $imagePath,
        ]);

        // Insert records into the pivot table.
        $book->bookCategories()->sync($categories->modelKeys());

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    // ADMIN: Update book
    public function adminUpdate(Request $request, Book $book)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|string|max:255',

            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:book_categories,id',

            'cover_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $categories = BookCategory::whereIn(
            'id',
            $validated['category_ids'] ?? []
        )->get();

        $book->title = $validated['title'];
        $book->author = $validated['author'];
        $book->price = $validated['price'];

        // Keep the old category column working for existing pages.
        $book->category = $categories->first()?->name ?? 'Uncategorized';

        if ($request->hasFile('cover_file')) {
            $this->deleteStoredImage($book->cover);

            $imagePath = $request->file('cover_file')
                ->store('books', 'public');

            $book->cover = 'storage/' . $imagePath;
        }

        $book->save();

        // Update book-category pivot records.
        $book->bookCategories()->sync($categories->modelKeys());

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    // ADMIN: Delete book
    public function adminDestroy(Request $request, Book $book)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $this->deleteStoredImage($book->cover);

        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    // Delete uploaded files without deleting the original seeded images.
    private function deleteStoredImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, 8));
        }
    }
}