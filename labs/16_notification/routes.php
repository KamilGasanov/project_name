<?php

use App\Http\Controllers\ArticleCrudController;
use App\Http\Controllers\ArticleNotificationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'lab16::index')->name('home');
Route::get('/articles/create', [ArticleCrudController::class, 'create'])->name('articles.create');
Route::post('/articles', [ArticleCrudController::class, 'store'])->name('articles.store');
Route::get('/articles/{article}', [ArticleCrudController::class, 'show'])->name('articles.show');
Route::post('/notifications/read-all', [ArticleNotificationController::class, 'readAll'])
    ->middleware('auth:sanctum')->name('notifications.readAll');
Route::post('/notifications/{notification}', [ArticleNotificationController::class, 'open'])
    ->whereUuid('notification')->middleware('auth:sanctum')->name('notifications.open');

require base_path('labs/3_main/info-routes.php');
