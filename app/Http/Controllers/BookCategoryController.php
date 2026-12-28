<?php

namespace App\Http\Controllers;

use App\Models\BookCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookCategoryController extends Controller
{
    // Display book categories
    public function index(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $categories = BookCategory::withCount('books')
            ->orderBy('name')
            ->get();

        return view('admin.categories', [
            'categories' => $categories,
            'heading' => 'Kategori Buku',
            'description' => 'Kelola kategori yang digunakan oleh buku.',
            'countField' => 'books_count',
            'countLabel' => 'buku',
            'storeRoute' => 'admin.book-categories.store',
            'updateRoute' => 'admin.book-categories.update',
            'destroyRoute' => 'admin.book-categories.destroy',
            'backRoute' => 'admin.books.index',
        ]);
    }

    // Create category
    public function store(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:book_categories,name',
        ]);

        BookCategory::create($validated);

        return back()->with('success', 'Kategori buku berhasil ditambahkan.');
    }

    // Update category
    public function update(
        Request $request,
        BookCategory $category
    ) {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('book_categories', 'name')
                    ->ignore($category->id),
            ],
        ]);

        $oldName = $category->name;

        // Keep the old books.category column synchronized.
        foreach ($category->books as $book) {
            if ($book->category === $oldName) {
                $book->category = $validated['name'];
                $book->save();
            }
        }

        $category->update($validated);

        return back()->with('success', 'Kategori buku berhasil diperbarui.');
    }

    // Delete category
    public function destroy(
        Request $request,
        BookCategory $category
    ) {
        abort_unless($request->user()?->isAdmin(), 403);

        $books = $category->books()->get();

        // Remove all pivot relationships for this category.
        $category->books()->detach();

        // Update the legacy category column.
        foreach ($books as $book) {
            $remainingCategory = $book->bookCategories()
                ->orderBy('book_categories.name')
                ->first();

            $book->category = $remainingCategory?->name ?? 'Uncategorized';
            $book->save();
        }

        $category->delete();

        return back()->with('success', 'Kategori buku berhasil dihapus.');
    }
}