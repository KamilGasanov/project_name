<?php

use App\Http\Controllers\ArticleCrudController;
use App\Http\Controllers\CommentController;
use App\Labs\ArticleCache\ArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ArticleController::class, 'index'])->name('home');
Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->where('article', '[1-9][0-9]*')->middleware('track-article-view')->name('articles.show');
Route::resource('articles', ArticleCrudController::class)->except(['index', 'show']);
Route::resource('articles.comments', CommentController::class)
    ->only(['store', 'edit', 'update', 'destroy'])
    ->scoped(['comment' => 'id']);

require base_path('labs/3_main/info-routes.php');
