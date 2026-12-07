<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'comment' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);
        
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file("image")->store('images', 'public');
        } else {
            $validated['image'] = null;
        }

        $request->user()->comments()->create([
            'article_id' => $article->id,
            'date' => Carbon::now()->translatedFormat('d F Y'),
            'comment' => $validated['comment'],
            'image' => $validated['image']
        ]);

        return back()->with('success', 'Komentar berhasil dikirim.');
    }

    public function update(Request $request, Article $article, Comment $comment)
    {
        $comment = $article->comments()
            ->whereKey($comment->id)
            ->firstOrFail();

        abort_unless(
            (int) $comment->user_id === (int) $request->user()->id,
            403
        );

        $validated = $request->validate([
            'comment' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'nullable|boolean',
        ]);

        $oldImage = $comment->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('comments', 'public');
        } elseif ($request->boolean('remove_image')) {
            $validated['image'] = null;
        }

        unset($validated['remove_image']);

        $comment->update($validated);

        if (
            $oldImage &&
            ($request->hasFile('image') || $request->boolean('remove_image'))
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        return back()->with('success', 'Komentar berhasil diperbarui.');
    }

    public function destroy(Request $request, Article $article, Comment $comment)
    {
        $comment = $article->comments()
            ->whereKey($comment->id)
            ->firstOrFail();

        abort_unless(
            $request->user()->isAdmin() || (int) $comment->user_id === (int) $request->user()->id,
            403
        );

        if ($comment->image) {
            Storage::disk('public')->delete($comment->image);
        }

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}