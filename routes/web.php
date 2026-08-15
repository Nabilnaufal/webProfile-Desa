<?php

use App\Http\Controllers\admin\ContactController as AdminContactController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\GalleryController;
use App\Http\Controllers\admin\NewsController;
use App\Http\Controllers\admin\PemerintahanController;
use App\Http\Controllers\admin\ProfilDesaController;
use App\Http\Controllers\admin\SettingController;
use App\Http\Controllers\admin\UserController as AdminUserController;
use App\Http\Controllers\user\ContactController;
use App\Http\Controllers\user\GalleryController as UserGalleryController;
use App\Http\Controllers\user\HomeController;
use App\Http\Controllers\user\NewsController as UserNewsController;
use App\Http\Controllers\user\PemerintahanController as UserPemerintahanController;
use App\Http\Controllers\user\ProfilDesaController as UserProfilDesaController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [UserProfilDesaController::class, 'index'])->name('profile');
Route::get('/pemerintahan', [UserPemerintahanController::class, 'index'])->name('government');
Route::get('/berita', [UserNewsController::class, 'index'])->name('news');
Route::get('/berita/{news}/show', [UserNewsController::class, 'show'])->name('news.show');
Route::get('/galeri', [UserGalleryController::class, 'index'])->name('gallery');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:5,1');

// Halaman Panel Admin (Terproteksi Autentikasi Admin & Verification Email)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {
    /* ==== dashboard ===== */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /* ==== Profile ===== */
    Route::get('/profile', [ProfilDesaController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfilDesaController::class, 'update'])->name('profile.update');

    /* ==== government ===== */
    Route::get('/government', [PemerintahanController::class, 'index'])->name('government.index');
    Route::post('/government', [PemerintahanController::class, 'store'])->name('government.store');
    Route::delete('/government/{pemerintahan}', [PemerintahanController::class, 'destroy'])->name('government.destroy');
    Route::get('/government/{pemerintahan}/edit', [PemerintahanController::class, 'edit'])->name('government.edit');
    Route::put('/government/{pemerintahan}', [PemerintahanController::class, 'update'])->name('government.update');
    Route::view('/government/form', 'admin.government-form')->name('government.form');

    /* ==== News ===== */
    Route::get('/news', [NewsController::class, 'index'])->name('news');
    Route::post('/news', [NewsController::class, 'store'])->name('news.store');
    Route::delete('/news/{news}', [NewsController::class, 'destroy'])->name('news.destroy');
    Route::get('/news/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/news/{news}', [NewsController::class, 'update'])->name('news.update');
    Route::view('/news/form', 'admin.news-form')->name('news.form');

    /* ==== gallery ===== */
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
    Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::delete('/gallery/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
    Route::get('/gallery/{gallery}/edit', [GalleryController::class, 'edit'])->name('gallery.edit');
    Route::put('/gallery/{gallery}', [GalleryController::class, 'update'])->name('gallery.update');
    Route::view('/gallery/form', 'admin.gallery-form')->name('gallery.form');

    /* ==== contacts / messages ===== */
    Route::get('/contacts', [AdminContactController::class, 'index'])->name('contact.index');
    Route::delete('/contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contact.destroy');

    /* ==== users / admin account management ===== */
    Route::get('/users', [AdminUserController::class, 'index'])->name('users');
    Route::get('/users/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users', [AdminUserController::class, 'update'])->name('users.update');

    /* ==== settings ===== */
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});

require __DIR__.'/auth.php';
