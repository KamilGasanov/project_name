<?php

use App\Http\Controllers\ArticleCrudController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'lab14::index')->name('home');
Route::get('/articles/create', [ArticleCrudController::class, 'create'])->name('articles.create');
Route::post('/articles', [ArticleCrudController::class, 'store'])->name('articles.store');
Route::get('/articles/{article}', [ArticleCrudController::class, 'show'])->name('articles.show');

require base_path('labs/3_main/info-routes.php');
