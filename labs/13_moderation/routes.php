<?php

use App\Http\Controllers\CommentModerationController;
use Illuminate\Support\Facades\Route;

require base_path('labs/8_hw3/routes.php');

Route::middleware('can:review-comments')->group(function () {
    Route::get('/queue', [CommentModerationController::class, 'index'])->name('queue');
    Route::patch('/queue/{comment}', [CommentModerationController::class, 'update'])->name('review');
});
