<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PageController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// ============ PUBLIC ============
Route::get('/', HomeController::class)->name('home');

Route::get('/berita',          [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{berita}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/kategori',            [KategoriController::class, 'index'])->name('kategori.index');
Route::get('/kategori/{kategori}', [KategoriController::class, 'show'])->name('kategori.show');

Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');
Route::get('/layanan', [PageController::class, 'layanan'])->name('layanan');
Route::get('/kontak',  [PageController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [PageController::class, 'submitKontak'])->name('kontak.submit');

// ============ ADMIN AUTH ============
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login',  [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login']);
    });

    Route::middleware(['auth', 'role:'.User::ROLE_ADMIN.','.User::ROLE_EDITOR])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/', AdminDashboardController::class)->name('dashboard');

        // Berita: admin & editor (editor dibatasi di controller)
        // Bind {berita} by ID untuk admin (model default pakai slug untuk public)
        Route::bind('admin_berita', fn ($value) => \App\Models\Berita::findOrFail($value));
        Route::get('berita',                     [AdminBeritaController::class, 'index'])->name('berita.index');
        Route::get('berita/create',              [AdminBeritaController::class, 'create'])->name('berita.create');
        Route::post('berita',                    [AdminBeritaController::class, 'store'])->name('berita.store');
        Route::get('berita/{admin_berita}/edit', [AdminBeritaController::class, 'edit'])->name('berita.edit');
        Route::put('berita/{admin_berita}',      [AdminBeritaController::class, 'update'])->name('berita.update');
        Route::post('berita/{admin_berita}',     [AdminBeritaController::class, 'update'])->name('berita.update.post');
        Route::delete('berita/{admin_berita}',   [AdminBeritaController::class, 'destroy'])->name('berita.destroy');

        // Admin-only
        Route::middleware('role:'.User::ROLE_ADMIN)->group(function () {
            Route::resource('kategori', AdminKategoriController::class)->except(['show', 'create', 'edit']);
            Route::resource('tag',      AdminTagController::class)->except(['show', 'create', 'edit']);
            Route::resource('user',     AdminUserController::class)->except(['show', 'create', 'edit']);
        });
    });
});
