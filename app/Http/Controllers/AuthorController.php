<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AuthorController extends Controller
{
    // PUBLIC: Display all authors
    public function authors()
    {
        $authors = Author::orderBy('name')->get();

        return view('authors', compact('authors'));
    }

    // ADMIN: Display authors
    public function adminIndex(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $authors = Author::orderByDesc('id')->get();

        return view('admin.authors', compact('authors'));
    }

    // ADMIN: Create author
    public function adminStore(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'field' => 'required|string|max:255',
            'bio' => 'required|string',
            'books' => 'required|integer|min:0',
            'initials' => 'required|string|max:5',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $image = null;

        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')
                ->store('authors', 'public');

            $image = 'storage/' . $imagePath;
        }

        Author::create([
            'name' => $validated['name'],
            'field' => $validated['field'],
            'bio' => $validated['bio'],
            'books' => $validated['books'],
            'initials' => $validated['initials'],
            'image' => $image,
        ]);

        return redirect()
            ->route('admin.authors.index')
            ->with('success', 'Penulis berhasil ditambahkan.');
    }

    // ADMIN: Update author
    public function adminUpdate(Request $request, Author $author)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'field' => 'required|string|max:255',
            'bio' => 'required|string',
            'books' => 'required|integer|min:0',
            'initials' => 'required|string|max:5',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $author->name = $validated['name'];
        $author->field = $validated['field'];
        $author->bio = $validated['bio'];
        $author->books = $validated['books'];
        $author->initials = $validated['initials'];

        if ($request->hasFile('image_file')) {
            $this->deleteStoredImage($author->image);

            $imagePath = $request->file('image_file')
                ->store('authors', 'public');

            $author->image = 'storage/' . $imagePath;
        }

        $author->save();

        return redirect()
            ->route('admin.authors.index')
            ->with('success', 'Data penulis berhasil diperbarui.');
    }

    // ADMIN: Delete author
    public function adminDestroy(Request $request, Author $author)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $this->deleteStoredImage($author->image);

        $author->delete();

        return redirect()
            ->route('admin.authors.index')
            ->with('success', 'Penulis berhasil dihapus.');
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, 8));
        }
    }
}