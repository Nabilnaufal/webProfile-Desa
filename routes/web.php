<?php

use App\Http\Controllers\admin\SettingController;
use App\Http\Controllers\user\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/profil', 'profile')->name('profile');
Route::view('/pemerintahan', 'government')->name('government');
Route::view('/berita', 'news')->name('news');
Route::view('/berita/detail', 'news-detail')->name('news.detail');
Route::view('/galeri', 'gallery')->name('gallery');
Route::view('/kontak', 'contact')->name('contact');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('/profile', 'admin.profile')->name('profile');
    Route::view('/government', 'admin.government')->name('government');
    Route::view('/government/form', 'admin.government-form')->name('government.form');
    Route::view('/news', 'admin.news')->name('news');
    Route::view('/news/form', 'admin.news-form')->name('news.form');
    Route::view('/gallery', 'admin.gallery')->name('gallery');
    Route::view('/gallery/form', 'admin.gallery-form')->name('gallery.form');
    Route::view('/users', 'admin.users')->name('users');
    Route::view('/users/form', 'admin.user-form')->name('users.form');
    Route::get('/settings', [SettingController::class, 'index'])
        ->name('settings.index');

    Route::put('/settings', [SettingController::class, 'update'])
        ->name('settings.update');
});
