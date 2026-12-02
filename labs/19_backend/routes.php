<?php

use App\Http\Controllers\API\ArticleController;
use App\Http\Controllers\API\AuthController;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;

Route::post('register', [AuthController::class, 'register'])->name('register');
Route::post('login', [AuthController::class, 'login'])->name('login');

Route::apiResource('articles', ArticleController::class)->only(['index', 'show']);

Route::middleware(['auth:sanctum', CheckAbilities::class.':backend:api'])->group(function () {
    Route::get('user', [AuthController::class, 'user'])->name('user');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::apiResource('articles', ArticleController::class)->only(['store', 'update', 'destroy']);
});
