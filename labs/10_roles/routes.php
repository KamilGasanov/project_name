<?php

use App\Models\Article;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('lab10::index', [
        'articles' => Article::withCount('approvedComments as comments_count')->latest('published_at')->orderByDesc('id')->paginate(5),
    ]);
})->name('home');

require base_path('labs/3_main/info-routes.php');
