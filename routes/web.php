<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardWebController;
use App\Http\Controllers\AuthController;

// Halaman Utama Web Produk AR (Publik)
Route::get('/', [CardWebController::class, 'landing'])->name('home');

// Route Autentikasi Admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin CRUD Kartu (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::resource('/admin/cards', CardWebController::class)->except(['show']);
});

// Halaman WebAR Scanner & Inventaris Kartu Pemain
Route::get('/ar-scanner', [CardWebController::class, 'scanner'])->name('ar.scanner');