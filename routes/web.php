<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ReviewController;

use Illuminate\Support\Facades\Route;

Route::get('/', [WebController::class, 'home']);
Route::get('/home', [WebController::class, 'home']);
Route::view('/login', 'login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::get('/services', [WebController::class, 'services']);
Route::get('/about', [WebController::class, 'about']);
Route::get('/authors', [AuthorController::class, 'authors']);
Route::get('/articles', [ArticleController::class, 'articles']);
Route::get('/articles/{article:slug}', [ArticleController::class, 'article']);
Route::get('/catalog', [BookController::class, 'bookCatalog']);
Route::get('/catalog', [BookController::class, 'index'])->name('catalog.index');
Route::get('/book/{book:id}', [BookController::class, 'book']);
Route::get('/publishing', [BookController::class, 'bookPublishing']);

Route::middleware('auth')->group(function () {
    Route::post(
        '/logout',
        [AuthController::class, 'logout']
    );

    Route::post(
        '/book/{book:id}/reviews',
        [ReviewController::class, 'store']
    );

    Route::put(
        '/book/{book:id}/reviews/{review}',
        [ReviewController::class, 'update']
    )->name('reviews.update');

    Route::delete(
        '/book/{book:id}/reviews/{review}',
        [ReviewController::class, 'destroy']
    )->name('reviews.destroy');

    Route::post(
        '/articles/{article:slug}/comments',
        [CommentController::class, 'store']
    );

    Route::put(
        '/articles/{article:slug}/comments/{comment}',
        [CommentController::class, 'update']
    )->name('comments.update');

    Route::delete(
        '/articles/{article:slug}/comments/{comment}',
        [CommentController::class, 'destroy']
    )->name('comments.destroy');
});