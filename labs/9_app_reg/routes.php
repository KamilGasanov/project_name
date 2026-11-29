<?php

use App\Http\Controllers\AppRegistrationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'lab9::home')->name('home');

Route::middleware('guest:web')->group(function () {
    Route::get('/register', [AppRegistrationController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AppRegistrationController::class, 'register'])
        ->middleware('throttle:10,1')->name('register.store');
    Route::get('/login', [AppRegistrationController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AppRegistrationController::class, 'login'])
        ->middleware('throttle:10,1')->name('login.store');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::view('/account', 'lab9::account')->name('account');
    Route::post('/logout', [AppRegistrationController::class, 'logout'])->name('logout');
});

require base_path('labs/3_main/info-routes.php');
