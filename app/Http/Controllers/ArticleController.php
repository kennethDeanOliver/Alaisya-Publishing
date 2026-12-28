<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;

class ArticleController extends Controller
{
    // PUBLIC: Display all articles
    public function articles()
    {
        $articles = Article::with('articleCategories')
            ->latest()
            ->get();

        return view('article.articles', compact('articles'));
    }

    // PUBLIC: Display an individual article
    public function article(Article $article)
    {
        $comments = $article->comments()->with('user')->get();

        return view('article.article', compact('article', 'comments'));
    }

    // ADMIN: Display articles and categories
    public function adminIndex(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $articles = Article::with('articleCategories')
            ->latest()
            ->get();

        $categories = ArticleCategory::orderBy('name')->get();

        return view('admin.articles', compact('articles', 'categories'));
    }

    // ADMIN: Create article
    public function adminStore(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $request->merge([
            'slug' => $request->filled('slug')
                ? Str::slug($request->input('slug'))
                : null,
        ]);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'unique:articles,slug',
            ],
            'author' => 'required|string|max:255',
            'date' => 'required|date',
            'excerpt' => 'required|string',
            'content' => 'nullable|string',
            'read_time' => 'required|string|max:255',

            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:article_categories,id',

            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'featured' => 'nullable|boolean',
        ]);

        $categories = ArticleCategory::whereIn(
            'id',
            $validated['category_ids'] ?? []
        )->get();

        $slug = $this->makeUniqueSlug(
            $validated['slug'] ?: $validated['title']
        );

        $image = null;

        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')
                ->store('articles', 'public');

            $image = 'storage/' . $imagePath;
        }

        $article = Article::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $categories->first()?->name ?? 'Uncategorized',
            'author' => $validated['author'],
            'date' => Carbon::parse($validated['date'])->format('d F Y'),
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'] ?? null,
            'image' => $image,
            'read_time' => $validated['read_time'],
            'featured' => $request->boolean('featured'),
        ]);

        // Insert records into the pivot table.
        $article->articleCategories()->sync($categories->modelKeys());

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    // ADMIN: Update article
    public function adminUpdate(Request $request, Article $article)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $request->merge([
            'slug' => $request->filled('slug')
                ? Str::slug($request->input('slug'))
                : null,
        ]);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('articles', 'slug')->ignore($article->id),
            ],
            'author' => 'required|string|max:255',
            'date' => 'required|date',
            'excerpt' => 'required|string',
            'content' => 'nullable|string',
            'read_time' => 'required|string|max:255',

            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:article_categories,id',

            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'featured' => 'nullable|boolean',
        ]);

        $categories = ArticleCategory::whereIn(
            'id',
            $validated['category_ids'] ?? []
        )->get();

        $article->title = $validated['title'];

        $article->slug = $this->makeUniqueSlug(
            $validated['slug'] ?: $validated['title'],
            $article->id
        );

        $article->category = $categories->first()?->name ?? 'Uncategorized';
        $article->author = $validated['author'];
        $article->date = Carbon::parse($validated['date'])->format('d F Y');
        $article->excerpt = $validated['excerpt'];
        $article->content = $validated['content'] ?? null;
        $article->read_time = $validated['read_time'];
        $article->featured = $request->boolean('featured');

        if ($request->hasFile('image_file')) {
            $this->deleteStoredImage($article->image);

            $imagePath = $request->file('image_file')
                ->store('articles', 'public');

            $article->image = 'storage/' . $imagePath;
        }

        $article->save();

        // Update article-category pivot records.
        $article->articleCategories()->sync($categories->modelKeys());

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    // ADMIN: Delete article
    public function adminDestroy(Request $request, Article $article)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $this->deleteStoredImage($article->image);

        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    // Generate a unique URL slug.
    private function makeUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'artikel';
        $slug = $base;
        $counter = 2;

        while (
            Article::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    // Delete uploaded files without deleting the original seeded images.
    private function deleteStoredImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, 8));
        }
    }
}