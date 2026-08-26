<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukKerajinanController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// ==========================================
// HALAMAN PUBLIK (tanpa login)
// ==========================================
Route::get('/', [PublicController::class, 'index'])->name('home');

// ==========================================
// AUTH
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// ADMIN (perlu login)
// ==========================================
Route::middleware('auth')->group(function () {
    // CRUD Produk Kerajinan
    Route::resource('admin/produk', ProdukKerajinanController::class)
        ->names('produk');

    // Export PDF
    Route::get('admin/produk-pdf', [ProdukKerajinanController::class, 'exportPdf'])
        ->name('produk.pdf');
});
