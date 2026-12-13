<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardWebController;

// Halaman Utama Web Produk AR Voyagers
Route::get('/', [CardWebController::class, 'landing'])->name('home');

// Halaman Admin CRUD Kartu
Route::resource('/admin/cards', CardWebController::class)->except(['show']);