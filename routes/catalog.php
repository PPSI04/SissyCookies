<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Modul informasi produk & stok (WBS 5.1.2) — halaman publik, tanpa login.
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/variants/{variant}', [ProductController::class, 'showVariant'])->name('variants.show');