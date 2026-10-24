<?php

use App\Http\Controllers\admin\ContactController as AdminContactController;
use App\Http\Controllers\admin\AgendaController as AdminAgendaController;
use App\Http\Controllers\admin\AnggotaUnitDesaController as AdminAnggotaUnitDesaController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\GalleryController;
use App\Http\Controllers\admin\NewsController;
use App\Http\Controllers\admin\PemerintahanController;
use App\Http\Controllers\admin\ProfilDesaController;
use App\Http\Controllers\admin\SettingController;
use App\Http\Controllers\admin\UnitDesaController as AdminUnitDesaController;
use App\Http\Controllers\admin\UserController as AdminUserController;
use App\Http\Controllers\user\AgendaController as UserAgendaController;
use App\Http\Controllers\user\ContactController;
use App\Http\Controllers\user\GalleryController as UserGalleryController;
use App\Http\Controllers\user\HomeController;
use App\Http\Controllers\user\NewsController as UserNewsController;
use App\Http\Controllers\user\PemerintahanController as UserPemerintahanController;
use App\Http\Controllers\user\ProfilDesaController as UserProfilDesaController;
use App\Http\Controllers\user\UnitDesaController as UserUnitDesaController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [UserProfilDesaController::class, 'index'])->name('profile');
Route::get('/unit-desa', [UserUnitDesaController::class, 'index'])->name('units.index');
Route::get('/unit-desa/{unit}', [UserUnitDesaController::class, 'show'])->name('units.show');
Route::get('/agenda', [UserAgendaController::class, 'index'])->name('agenda.index');
Route::get('/pemerintahan', [UserPemerintahanController::class, 'index'])->name('government');
Route::get('/berita', [UserNewsController::class, 'index'])->name('news');
Route::get('/berita/{news}/show', [UserNewsController::class, 'show'])->name('news.show');
Route::get('/galeri', [UserGalleryController::class, 'index'])->name('gallery');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:5,1');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'active'])->group(function () {
    /* ==== account profile ===== */
    Route::get('/account/profile', [AdminUserController::class, 'profile'])->name('account.profile');
    Route::put('/account/profile', [AdminUserController::class, 'updateProfile'])->name('account.profile.update');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'active', 'verified'])->group(function () {
    /* ==== dashboard ===== */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /* ==== Profile ===== */
    Route::get('/profile', [ProfilDesaController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfilDesaController::class, 'update'])->name('profile.update');

    /* ==== lembaga desa ===== */
    Route::get('/unit-desa', [AdminUnitDesaController::class, 'index'])->name('units.index');
    Route::get('/unit-desa/tambah', [AdminUnitDesaController::class, 'create'])->name('units.create');
    Route::post('/unit-desa', [AdminUnitDesaController::class, 'store'])->name('units.store');
    Route::get('/unit-desa/{unit}/edit', [AdminUnitDesaController::class, 'edit'])->name('units.edit');
    Route::put('/unit-desa/{unit}', [AdminUnitDesaController::class, 'update'])->name('units.update');
    Route::delete('/unit-desa/{unit}', [AdminUnitDesaController::class, 'destroy'])->name('units.destroy');
    Route::get('/unit-desa/{unit}/anggota', [AdminAnggotaUnitDesaController::class, 'index'])->name('units.members.index');
    Route::get('/unit-desa/{unit}/anggota/tambah', [AdminAnggotaUnitDesaController::class, 'create'])->name('units.members.create');
    Route::post('/unit-desa/{unit}/anggota', [AdminAnggotaUnitDesaController::class, 'store'])->name('units.members.store');
    Route::get('/unit-desa/{unit}/anggota/{anggota}/edit', [AdminAnggotaUnitDesaController::class, 'edit'])->name('units.members.edit');
    Route::put('/unit-desa/{unit}/anggota/{anggota}', [AdminAnggotaUnitDesaController::class, 'update'])->name('units.members.update');
    Route::delete('/unit-desa/{unit}/anggota/{anggota}', [AdminAnggotaUnitDesaController::class, 'destroy'])->name('units.members.destroy');

    /* ==== agenda ===== */
    Route::get('/agenda', [AdminAgendaController::class, 'index'])->name('agenda.index');
    Route::get('/agenda/tambah', [AdminAgendaController::class, 'create'])->name('agenda.create');
    Route::post('/agenda', [AdminAgendaController::class, 'store'])->name('agenda.store');
    Route::get('/agenda/{agenda}/edit', [AdminAgendaController::class, 'edit'])->name('agenda.edit');
    Route::put('/agenda/{agenda}', [AdminAgendaController::class, 'update'])->name('agenda.update');
    Route::delete('/agenda/{agenda}', [AdminAgendaController::class, 'destroy'])->name('agenda.destroy');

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

    Route::middleware('superadmin')->group(function () {
        /* ==== users / admin account management ===== */
        Route::get('/users', [AdminUserController::class, 'index'])->name('users');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::patch('/users/{user}/status', [AdminUserController::class, 'toggleStatus'])->name('users.status');

        /* ==== settings ===== */
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});

require __DIR__.'/auth.php';
