<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ManuscriptController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BookCategoryController;
use App\Http\Controllers\ArticleCategoryController;

use Illuminate\Support\Facades\Route;

// PUBLIC ROUTES

Route::get('/', [WebController::class, 'home']);
Route::get('/home', [WebController::class, 'home']);

Route::view('/login', 'login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

Route::get('/services', [WebController::class, 'services']);
Route::get('/about', [WebController::class, 'about']);

Route::get('/contacts', [ContactController::class, 'contacts']);
Route::get('/authors', [AuthorController::class, 'authors']);

Route::get('/articles', [ArticleController::class, 'articles']);
Route::get('/articles/{article:slug}', [ArticleController::class, 'article']);

Route::get('/catalog', [BookController::class, 'index'])
    ->name('catalog.index');

Route::get('/book/{book:id}', [BookController::class, 'book']);

Route::get('/publishing', [ManuscriptController::class, 'publishing']);


// AUTHENTICATED ROUTES

Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout']);


    // REVIEWS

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


    // COMMENTS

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


    // CONTACTS

    Route::post(
        '/contacts',
        [ContactController::class, 'store']
    )->name('contacts.store');

    Route::put(
        '/contacts/{contact}',
        [ContactController::class, 'update']
    )->name('contacts.update');

    Route::delete(
        '/contacts/{contact}',
        [ContactController::class, 'destroy']
    )->name('contacts.destroy');


    // MANUSCRIPTS

    Route::post(
        '/publishing',
        [ManuscriptController::class, 'store']
    )->name('manuscripts.store');


    // ADMIN CRUD ROUTES

    Route::prefix('admin')->name('admin.')->group(function () {

        // BOOKS

        Route::get('/books', [BookController::class, 'adminIndex'])
            ->name('books.index');

        Route::post('/books', [BookController::class, 'adminStore'])
            ->name('books.store');

        Route::put('/books/{book}', [BookController::class, 'adminUpdate'])
            ->name('books.update');

        Route::delete('/books/{book}', [BookController::class, 'adminDestroy'])
            ->name('books.destroy');


        // ARTICLES

        Route::get('/articles', [ArticleController::class, 'adminIndex'])
            ->name('articles.index');

        Route::post('/articles', [ArticleController::class, 'adminStore'])
            ->name('articles.store');

        Route::put('/articles/{article}', [ArticleController::class, 'adminUpdate'])
            ->name('articles.update');

        Route::delete('/articles/{article}', [ArticleController::class, 'adminDestroy'])
            ->name('articles.destroy');


        // AUTHORS

        Route::get('/authors', [AuthorController::class, 'adminIndex'])
            ->name('authors.index');

        Route::post('/authors', [AuthorController::class, 'adminStore'])
            ->name('authors.store');

        Route::put('/authors/{author}', [AuthorController::class, 'adminUpdate'])
            ->name('authors.update');

        Route::delete('/authors/{author}', [AuthorController::class, 'adminDestroy'])
            ->name('authors.destroy');


        // BOOK CATEGORIES

        Route::get(
            '/book-categories',
            [BookCategoryController::class, 'index']
        )->name('book-categories.index');

        Route::post(
            '/book-categories',
            [BookCategoryController::class, 'store']
        )->name('book-categories.store');

        Route::put(
            '/book-categories/{category}',
            [BookCategoryController::class, 'update']
        )->name('book-categories.update');

        Route::delete(
            '/book-categories/{category}',
            [BookCategoryController::class, 'destroy']
        )->name('book-categories.destroy');


        // ARTICLE CATEGORIES

        Route::get(
            '/article-categories',
            [ArticleCategoryController::class, 'index']
        )->name('article-categories.index');

        Route::post(
            '/article-categories',
            [ArticleCategoryController::class, 'store']
        )->name('article-categories.store');

        Route::put(
            '/article-categories/{category}',
            [ArticleCategoryController::class, 'update']
        )->name('article-categories.update');

        Route::delete(
            '/article-categories/{category}',
            [ArticleCategoryController::class, 'destroy']
        )->name('article-categories.destroy');

    });

});