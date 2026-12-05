<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'comment' => 'required|string',
        ]);

        $article->comments()->create([
            'name' => $validated['name'] ?? 'Pembaca',
            'date' => Carbon::now()->translatedFormat('d F Y'),
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Komentar berhasil dikirim.');
    }
}