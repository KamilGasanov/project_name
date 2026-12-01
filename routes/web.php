<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('3_main')->name('lab3.')->group(base_path('labs/3_main/routes.php'));

Route::prefix('4_preview')->name('lab4.')->group(base_path('labs/4_preview/routes.php'));

Route::prefix('5_reg')->name('lab5.')->group(base_path('labs/5_reg/routes.php'));

Route::prefix('6_articles')->name('lab6.')->group(base_path('labs/6_articles/routes.php'));

Route::prefix('7_crud')->name('lab7.')->group(base_path('labs/7_crud/routes.php'));

Route::prefix('8_hw3')->name('lab8.')->group(base_path('labs/8_hw3/routes.php'));

Route::prefix('9_app_reg')->name('lab9.')->group(base_path('labs/9_app_reg/routes.php'));

Route::prefix('10_roles')->name('lab10.')->group(base_path('labs/10_roles/routes.php'));

Route::prefix('11_hw4')->name('lab11.')->group(base_path('labs/11_hw4/routes.php'));

Route::prefix('12_email')->name('lab12.')->group(base_path('labs/12_email/routes.php'));

Route::prefix('13_moderation')->name('lab13.')->group(base_path('labs/13_moderation/routes.php'));

Route::prefix('14_mass_1')->name('lab14.')->group(base_path('labs/14_mass_1/routes.php'));

Route::prefix('15_mass_2')->name('lab15.')->group(base_path('labs/15_mass_2/routes.php'));

Route::prefix('16_notification')->name('lab16.')->group(base_path('labs/16_notification/routes.php'));

Route::prefix('17_cache')->name('lab17.')->group(base_path('labs/17_cache/routes.php'));

Route::prefix('18_planning')->name('lab18.')->group(base_path('labs/18_planning/routes.php'));
