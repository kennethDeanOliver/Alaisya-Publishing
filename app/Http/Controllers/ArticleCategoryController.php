<?php

namespace App\Http\Controllers;

use App\Models\ArticleCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticleCategoryController extends Controller
{
    // Display article categories
    public function index(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $categories = ArticleCategory::withCount('articles')
            ->orderBy('name')
            ->get();

        return view('admin.categories', [
            'categories' => $categories,
            'heading' => 'Kategori Artikel',
            'description' => 'Kelola kategori yang digunakan oleh artikel.',
            'countField' => 'articles_count',
            'countLabel' => 'artikel',
            'storeRoute' => 'admin.article-categories.store',
            'updateRoute' => 'admin.article-categories.update',
            'destroyRoute' => 'admin.article-categories.destroy',
            'backRoute' => 'admin.articles.index',
        ]);
    }

    // Create category
    public function store(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:article_categories,name',
        ]);

        ArticleCategory::create($validated);

        return back()->with('success', 'Kategori artikel berhasil ditambahkan.');
    }

    // Update category
    public function update(
        Request $request,
        ArticleCategory $category
    ) {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('article_categories', 'name')
                    ->ignore($category->id),
            ],
        ]);

        $oldName = $category->name;

        // Keep the old articles.category column synchronized.
        foreach ($category->articles as $article) {
            if ($article->category === $oldName) {
                $article->category = $validated['name'];
                $article->save();
            }
        }

        $category->update($validated);

        return back()->with('success', 'Kategori artikel berhasil diperbarui.');
    }

    // Delete category
    public function destroy(
        Request $request,
        ArticleCategory $category
    ) {
        abort_unless($request->user()?->isAdmin(), 403);

        $articles = $category->articles()->get();

        // Remove all pivot relationships for this category.
        $category->articles()->detach();

        // Update the legacy category column.
        foreach ($articles as $article) {
            $remainingCategory = $article->articleCategories()
                ->orderBy('article_categories.name')
                ->first();

            $article->category = $remainingCategory?->name ?? 'Uncategorized';
            $article->save();
        }

        $category->delete();

        return back()->with('success', 'Kategori artikel berhasil dihapus.');
    }
}