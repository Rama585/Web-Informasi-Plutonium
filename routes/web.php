<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PostController;

// ==================== AUTH ROUTES ====================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==================== ADMIN ROUTES ====================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class);
    Route::resource('posts', PostController::class);
});

// ==================== PUBLIC ROUTES ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cari', [HomeController::class, 'search'])->name('search');
Route::get('/kategori/{category:slug}', [HomeController::class, 'category'])->name('category');

// ==================== WILDCARD ROUTE (TERAKHIR) ====================
// PENTING: Ini harus di paling bawah
Route::get('/{category:slug}/{post:slug}', [HomeController::class, 'post'])
    ->name('post.show')
    ->where('category', '^(?!admin|login|logout|cari).*$'); // Exclude admin routes


Route::get('/test-post-view', function () {
    // Test 1: Cek apakah view ada
    if (view()->exists('admin.posts.index')) {
        return 'View admin.posts.index ADA!';
    } else {
        return 'View admin.posts.index TIDAK ADA!';
    }

    // Test 2: Coba load view
    // return view('admin.posts.index');

    // Tambah di bagian manapun, misal sebelum route terakhir
// web.php
Route::get('/debug-gambar', function() {
    return view('debug.gambar');
});


});
