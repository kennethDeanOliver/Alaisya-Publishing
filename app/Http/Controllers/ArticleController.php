<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function articles()
    {
        $articles = Article::all();
        return view('article.articles', compact('articles'));
    }

    public function article(Article $article)
    {
        $comments = $article->comments()->with('user')->get();
        return view('article.article', compact('article', 'comments'));
    }
}